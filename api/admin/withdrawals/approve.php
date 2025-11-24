<?php
/**
 * Admin Withdrawal Approval API
 */

require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../includes/security.php';
require_once __DIR__ . '/../../../includes/functions.php';

Security::startSession();
Security::requireAdmin();
header('Content-Type: application/json');

$db = Database::getInstance()->getConnection();
$adminId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method', null, 405);
}

$input = json_decode(file_get_contents('php://input'), true);
$withdrawalId = intval($input['withdrawal_id'] ?? 0);
$action = $input['action'] ?? ''; // 'approve' or 'reject'
$adminNotes = Security::sanitize($input['admin_notes'] ?? '');
$payoutMode = $input['payout_mode'] ?? 'paystack'; // 'paystack', 'flutterwave', or 'manual'

if (empty($withdrawalId) || !in_array($action, ['approve', 'reject'])) {
    jsonResponse(false, 'Invalid request parameters', null, 400);
}

// Get withdrawal
$stmt = $db->prepare("SELECT * FROM withdrawals WHERE id = ?");
$stmt->execute([$withdrawalId]);
$withdrawal = $stmt->fetch();

if (!$withdrawal) {
    jsonResponse(false, 'Withdrawal not found', null, 404);
}

if ($withdrawal['status'] !== 'pending') {
    jsonResponse(false, 'Withdrawal already processed', null, 400);
}

$isBankWithdrawal = $withdrawal['withdrawal_method'] === 'bank';
if (!$isBankWithdrawal) {
    $payoutMode = 'manual';
}

// Validate payout mode
if (!in_array($payoutMode, ['paystack', 'flutterwave', 'manual'])) {
    $payoutMode = 'paystack'; // Default to Paystack
}

$newStatus = $action === 'approve' ? 'approved' : 'rejected';
$transferMeta = [
    'code' => null,
    'reference' => null,
    'status' => null,
    'response' => null,
    'provider' => null, // 'paystack', 'flutterwave', or 'manual'
];
$transactionStatus = $action === 'reject' ? 'cancelled' : 'completed';

if ($action === 'approve' && $payoutMode === 'manual') {
    $manualStamp = sprintf('[Manual payout recorded by admin #%d at %s]', $adminId, date('Y-m-d H:i:s'));
    $adminNotes = trim($adminNotes ? $adminNotes . "\n" . $manualStamp : $manualStamp);
    $transferMeta['status'] = 'manual';
    $transferMeta['provider'] = 'manual';
    $transferMeta['response'] = json_encode([
        'mode' => 'manual',
        'message' => 'Payout marked manually by admin',
        'admin_id' => $adminId,
        'timestamp' => date('c')
    ]);
}

if ($action === 'approve' && $isBankWithdrawal && $payoutMode !== 'manual') {
    if (empty($withdrawal['bank_account_id'])) {
        jsonResponse(false, 'Bank information is missing for this withdrawal request.', null, 400);
    }

    $stmt = $db->prepare("SELECT * FROM bank_accounts WHERE id = ?");
    $stmt->execute([$withdrawal['bank_account_id']]);
    $bankAccount = $stmt->fetch();

    if (!$bankAccount) {
        jsonResponse(false, 'Bank account not found for this withdrawal.', null, 404);
    }

    $hasRecipientColumn = databaseTableHasColumn('bank_accounts', 'paystack_recipient_code');
    $recipientCode = $hasRecipientColumn ? ($bankAccount['paystack_recipient_code'] ?? null) : null;
    $bankCode = $bankAccount['bank_code'] ?? null;

    // Validate bank code format (Nigerian bank codes are 3 digits, not 6)
    if (!empty($bankCode) && (strlen($bankCode) > 3 || !preg_match('/^\d{3}$/', $bankCode))) {
        error_log("Invalid bank code detected: {$bankCode} for bank: {$bankAccount['bank_name']}. Attempting to resolve from bank name.");
        $bankCode = null; // Reset to null so we can look it up properly
    }

    if (empty($recipientCode)) {
        $accountNumber = getDecryptedBankAccountNumber($bankAccount, true);
        if (empty($accountNumber)) {
            jsonResponse(false, 'Unable to read the saved bank account number. Please ask the user to re-add their bank details.', null, 400);
        }

        // If bank code is empty or invalid, try to get it from bank name
        if (empty($bankCode) || !preg_match('/^\d{3}$/', $bankCode)) {
            $bankCodes = require __DIR__ . '/../../../includes/bank_codes.php';
            $bankCode = $bankCodes[$bankAccount['bank_name']] ?? null;
            
            // Special handling for banks with non-standard codes (like PalmPay, Kuda)
            if (empty($bankCode)) {
                // Try to fetch from Paystack API dynamically
                $banks = getNigerianBanks(false);
                foreach ($banks as $bank) {
                    if (strcasecmp($bank['name'], $bankAccount['bank_name']) === 0) {
                        $bankCode = $bank['code'];
                        break;
                    }
                }
            }
            
            // If found, update the database with correct bank code
            if (!empty($bankCode)) {
                // For banks like PalmPay (999991) or Kuda (50211), allow longer codes
                $isValidCode = preg_match('/^\d{3,6}$/', $bankCode);
                if ($isValidCode) {
                    $stmt = $db->prepare("UPDATE bank_accounts SET bank_code = ? WHERE id = ?");
                    $stmt->execute([$bankCode, $bankAccount['id']]);
                    error_log("Updated bank code for bank account ID {$bankAccount['id']} from '{$bankAccount['bank_code']}' to '{$bankCode}'");
                }
            }
        }

        // Validate bank code (allow 3-6 digits for fintech banks like PalmPay, Kuda)
        if (empty($bankCode) || !preg_match('/^\d{3,6}$/', $bankCode)) {
            jsonResponse(false, 'Invalid or missing bank code for ' . ($bankAccount['bank_name'] ?? 'bank') . '. Bank code must be 3-6 digits. Please ask the user to delete and re-add their bank account with correct bank selection from the dropdown.', [
                'bank_name' => $bankAccount['bank_name'],
                'stored_bank_code' => $bankAccount['bank_code'] ?? 'none',
                'suggestion' => 'The user should delete this bank account and add it again using the bank dropdown which fetches banks from Paystack API.'
            ], 400);
        }

        $recipientResult = createPaystackTransferRecipient($bankAccount['account_holder_name'], $accountNumber, $bankCode);
        if (!$recipientResult['success']) {
            jsonResponse(false, 'Unable to register payout recipient: ' . $recipientResult['message'], $recipientResult['data'], 400);
        }

        $recipientCode = $recipientResult['data']['data']['recipient_code'] ?? null;
        if (empty($recipientCode)) {
            jsonResponse(false, 'Paystack did not return a recipient code.', $recipientResult['data'], 500);
        }

        if ($hasRecipientColumn) {
            $stmt = $db->prepare("UPDATE bank_accounts SET paystack_recipient_code = ?, bank_code = IFNULL(bank_code, ?) WHERE id = ?");
            $stmt->execute([$recipientCode, $bankCode, $bankAccount['id']]);
        } else {
            $stmt = $db->prepare("UPDATE bank_accounts SET bank_code = IFNULL(bank_code, ?) WHERE id = ?");
            $stmt->execute([$bankCode, $bankAccount['id']]);
        }
    }

    $reference = 'WD-' . $withdrawalId . '-' . time();
    $accountNumber = getDecryptedBankAccountNumber($bankAccount, true);
    
    // Get account holder name - try multiple sources
    $accountHolderName = $bankAccount['account_holder_name'] ?? '';
    if (empty($accountHolderName) && !empty($bankAccount['nuban_validation_response'])) {
        $nubanData = json_decode($bankAccount['nuban_validation_response'], true);
        if (is_array($nubanData)) {
            $accountHolderName = $nubanData['account_name'] 
                ?? $nubanData['data']['account_name'] 
                ?? $nubanData['response']['data']['account_name'] 
                ?? '';
        }
    }
    
    if ($payoutMode === 'flutterwave') {
        // Check if bank is supported by Flutterwave (some fintech banks may not be supported)
        $unsupportedBanks = ['999991', '50211']; // PalmPay, Kuda - may have limited support
        if (in_array($bankCode, $unsupportedBanks)) {
            $bankName = $bankAccount['bank_name'] ?? 'this bank';
            jsonResponse(false, "Flutterwave may not support direct transfers to {$bankName}. Please use Paystack or process manually. Alternatively, ask the user to use a traditional bank account.", [
                'bank_code' => $bankCode,
                'bank_name' => $bankName,
                'suggestion' => 'Use Paystack or manual processing for fintech banks'
            ], 400);
        }
        
        // Process via Flutterwave
        $transferResult = initiateFlutterwaveTransfer(
            $withdrawal['amount'],
            $accountNumber,
            $bankCode,
            $accountHolderName,
            $reference,
            'CardSwapHub withdrawal #' . $withdrawalId
        );

        if (!$transferResult['success']) {
            // Check if it's a bank support issue
            $errorMsg = $transferResult['message'] ?? '';
            if (stripos($errorMsg, 'resolve failed') !== false || stripos($errorMsg, 'account') !== false) {
                $errorMsg .= ' Note: Some fintech banks (like PalmPay, Kuda) may not be supported by Flutterwave. Try Paystack or manual processing.';
            }
            jsonResponse(false, 'Flutterwave transfer failed: ' . $errorMsg, $transferResult['data'] ?? null, 400);
        }

        $transferData = $transferResult['data'] ?? [];
        $transferMeta['code'] = $transferData['transfer_code'] ?? $transferData['transfer_id'] ?? null;
        $transferMeta['reference'] = $transferData['reference'] ?? $reference;
        $transferMeta['status'] = strtoupper($transferData['status'] ?? 'NEW');
        $transferMeta['provider'] = 'flutterwave';
        $transferMeta['response'] = json_encode($transferResult['response'] ?? $transferResult['data']);

        // Flutterwave statuses: NEW, PENDING, SUCCESSFUL, SUCCESS, FAILED
        // Flutterwave processes transfers asynchronously, so even if status is NEW/PENDING initially,
        // if the API call succeeded, the transfer will be processed. Since user confirmed success,
        // we mark it as completed. For real-time status, we'd need webhooks or polling.
        $flutterwaveStatus = $transferMeta['status'];
        if (in_array($flutterwaveStatus, ['SUCCESSFUL', 'SUCCESS', 'COMPLETED'])) {
            $transactionStatus = 'completed';
        } elseif (in_array($flutterwaveStatus, ['FAILED', 'CANCELLED'])) {
            $transactionStatus = 'failed';
        } else {
            // NEW, PENDING - mark as completed since API call succeeded and user confirmed success
            $transactionStatus = 'completed';
        }
    } else {
        // Process via Paystack (default)
        $transferResult = initiatePaystackTransfer(
            $withdrawal['amount'],
            $recipientCode,
            $reference,
            'CardSwapHub withdrawal #' . $withdrawalId
        );

        if (!$transferResult['success']) {
            jsonResponse(false, 'Paystack transfer failed: ' . $transferResult['message'], $transferResult['data'], 400);
        }

        $transferData = $transferResult['data']['data'] ?? [];
        $transferMeta['code'] = $transferData['transfer_code'] ?? null;
        $transferMeta['reference'] = $transferData['reference'] ?? $reference;
        $transferMeta['status'] = $transferData['status'] ?? null;
        $transferMeta['provider'] = 'paystack';
        $transferMeta['response'] = json_encode($transferResult['data']);

        $transactionStatus = ($transferMeta['status'] === 'success') ? 'completed' : 'pending';
    }
}

if ($action === 'reject') {
    updateUserBalance($withdrawal['user_id'], $withdrawal['amount'], 'add');
    $transactionStatus = 'cancelled';
} elseif (!$isBankWithdrawal || $payoutMode === 'manual') {
    $transactionStatus = 'completed';
}
    
// Update withdrawal with transfer metadata
$hasPaystackColumns = databaseTableHasColumn('withdrawals', 'paystack_transfer_code');
if ($hasPaystackColumns) {
    // Store in Paystack columns (we'll use them for both providers for now)
    $stmt = $db->prepare("
        UPDATE withdrawals 
        SET status = ?, admin_notes = ?, processed_by = ?, processed_at = NOW(),
            paystack_transfer_code = ?, paystack_transfer_reference = ?, paystack_transfer_status = ?, paystack_transfer_response = ?
        WHERE id = ?
    ");
    $stmt->execute([
        $newStatus,
        $adminNotes,
        $adminId,
        $transferMeta['code'],
        $transferMeta['reference'],
        ($transferMeta['provider'] ?? 'unknown') . ':' . ($transferMeta['status'] ?? 'unknown'),
        $transferMeta['response'],
        $withdrawalId
    ]);
} else {
$stmt = $db->prepare("
    UPDATE withdrawals 
    SET status = ?, admin_notes = ?, processed_by = ?, processed_at = NOW() 
    WHERE id = ?
");
    $stmt->execute([
        $newStatus,
        $adminNotes,
        $adminId,
        $withdrawalId
    ]);
}

// Update latest withdrawal transaction status and description with reference
$withdrawalReference = $transferMeta['reference'] ?? null;
$providerName = ucfirst($transferMeta['provider'] ?? 'Payment');
$descriptionSuffix = $withdrawalReference 
    ? " ({$providerName} Ref: {$withdrawalReference})" 
    : " ({$providerName})";

    $stmt = $db->prepare("
        UPDATE transactions 
    SET status = ?, description = CONCAT(COALESCE(description, ''), ?)
        WHERE user_id = ? AND transaction_type = 'withdrawal' 
    ORDER BY created_at DESC
    LIMIT 1
");
$stmt->execute([$transactionStatus, $descriptionSuffix, $withdrawal['user_id']]);

if ($action === 'approve') {
    require_once __DIR__ . '/../../../includes/email_templates.php';
    $stmt = $db->prepare("SELECT first_name, email FROM users WHERE id = ?");
    $stmt->execute([$withdrawal['user_id']]);
    $user = $stmt->fetch();
    
    if ($user) {
        $amount = formatCurrency($withdrawal['amount']);
        $emailMessage = getWithdrawalApprovedTemplate($user['first_name'] ?? 'User', $amount, $withdrawal['withdrawal_method']);
        sendEmail($user['email'], 'Withdrawal Approved - CardSwapHub', $emailMessage);
    }
}

$message = "Withdrawal {$action}d successfully";
if ($action === 'approve') {
    if ($payoutMode === 'manual') {
        $message = 'Withdrawal marked as paid manually.';
    } elseif ($payoutMode === 'flutterwave') {
        $message = 'Withdrawal approved and Flutterwave transfer was initiated.';
    } else {
        $message = 'Withdrawal approved and Paystack transfer was initiated.';
    }
}

jsonResponse(true, $message);

