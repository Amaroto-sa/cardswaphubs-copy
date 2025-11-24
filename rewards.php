<?php
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

Security::requireLogin();

$db = Database::getInstance()->getConnection();
$userId = $_SESSION['user_id'];

$rewardPoints = getUserRewardPoints($userId);

// Get reward points history
$stmt = $db->prepare("
    SELECT * FROM reward_points 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 50
");
$stmt->execute([$userId]);
$pointsHistory = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reward Points - CardSwapHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #6d28d9;
            --dark: #0f172a;
            --light: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(124, 58, 237, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(236, 72, 153, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(124, 58, 237, 0.05) 0%, transparent 50%);
            z-index: -1;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .gradient-text {
            background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
        }

        .card-hover {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .glow {
            box-shadow: 0 0 20px rgba(124, 58, 237, 0.5);
        }

        .shine-effect {
            position: relative;
            overflow: hidden;
        }

        .shine-effect::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .shine-effect:hover::before {
            left: 100%;
        }

        .floating {
            animation: floating 6s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translate(0, 0px); }
            50% { transform: translate(0, -15px); }
            100% { transform: translate(0, 0px); }
        }

        .points-earned {
            background: rgba(34, 197, 94, 0.1);
            color: rgb(34, 197, 94);
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .points-spent {
            background: rgba(239, 68, 68, 0.1);
            color: rgb(239, 68, 68);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .points-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .history-item {
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .history-item:hover {
            background: rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="text-white">
    <!-- Floating background elements -->
    <div class="absolute -top-10 -left-10 w-64 h-40 bg-white/5 rounded-2xl transform rotate-6 floating" style="animation-delay: 0s;"></div>
    <div class="absolute -bottom-10 -right-10 w-64 h-40 bg-purple-500/10 rounded-2xl transform -rotate-6 floating" style="animation-delay: 1s;"></div>
    
    <?php include 'includes/navbar.php'; ?>
    
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative z-10">
        <!-- Main Points Display -->
        <div class="glass-effect rounded-2xl p-8 mb-8 text-center card-hover">
            <div class="flex justify-center items-center mb-6">
                <div class="w-20 h-20 rounded-full bg-purple-500/20 flex items-center justify-center mr-4">
                    <i class="fas fa-trophy text-purple-400 text-3xl"></i>
                </div>
                <div class="text-left">
                    <h2 class="text-3xl font-black mb-2">Reward Points</h2>
                    <p class="text-gray-300">Earn points with every transaction and referral!</p>
                </div>
            </div>
            
            <div class="flex items-center justify-center mb-6">
                <div class="text-center">
                    <p class="text-6xl font-black gradient-text mb-2"><?php echo number_format($rewardPoints); ?></p>
                    <p class="text-gray-300 text-lg">Available Points</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
                <div class="text-center p-4">
                    <div class="w-12 h-12 bg-blue-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-gift text-blue-400"></i>
                    </div>
                    <p class="text-gray-300 text-sm">Points Value</p>
                    <p class="text-xl font-bold text-white"><?php echo formatCurrency($rewardPoints * 0.1); ?></p>
                </div>
                
                <div class="text-center p-4">
                    <div class="w-12 h-12 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-star text-green-400"></i>
                    </div>
                    <p class="text-gray-300 text-sm">Your Tier</p>
                    <p class="text-xl font-bold text-white">
                        <?php 
                            if ($rewardPoints >= 5000) echo 'Gold';
                            elseif ($rewardPoints >= 1000) echo 'Silver';
                            else echo 'Bronze';
                        ?>
                    </p>
                </div>
                
                <div class="text-center p-4">
                    <div class="w-12 h-12 bg-purple-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-bolt text-purple-400"></i>
                    </div>
                    <p class="text-gray-300 text-sm">Next Tier</p>
                    <p class="text-xl font-bold text-white">
                        <?php 
                            if ($rewardPoints >= 5000) echo 'Max';
                            elseif ($rewardPoints >= 1000) echo 'Gold ('.number_format(5000 - $rewardPoints).' more)';
                            else echo 'Silver ('.number_format(1000 - $rewardPoints).' more)';
                        ?>
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- How to Earn Points -->
            <div class="glass-effect rounded-2xl p-6 card-hover">
                <h3 class="text-2xl font-bold text-white mb-6 flex items-center">
                    <i class="fas fa-medal text-yellow-400 mr-3"></i>
                    How to Earn Points
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-blue-500/10 rounded-lg border border-blue-500/20">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-500/20 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-upload text-blue-400"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-white">Gift Card Submission</p>
                                <p class="text-blue-300 text-sm">Submit any gift card</p>
                            </div>
                        </div>
                        <span class="text-lg font-bold text-blue-400">+<?php echo POINTS_PER_SUBMISSION; ?> pts</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-green-500/10 rounded-lg border border-green-500/20">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-check-circle text-green-400"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-white">Successful Redemption</p>
                                <p class="text-green-300 text-sm">Completed transaction</p>
                            </div>
                        </div>
                        <span class="text-lg font-bold text-green-400">+<?php echo POINTS_PER_REDEMPTION; ?> pts</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-purple-500/10 rounded-lg border border-purple-500/20">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-user-friends text-purple-400"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-white">Refer a Friend</p>
                                <p class="text-purple-300 text-sm">When they sign up</p>
                            </div>
                        </div>
                        <span class="text-lg font-bold text-purple-400">+<?php echo POINTS_PER_REFERRAL; ?> pts</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-yellow-500/10 rounded-lg border border-yellow-500/20">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-yellow-500/20 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-birthday-cake text-yellow-400"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-white">Birthday Bonus</p>
                                <p class="text-yellow-300 text-sm">Annual celebration</p>
                            </div>
                        </div>
                        <span class="text-lg font-bold text-yellow-400">+100 pts</span>
                    </div>
                </div>
                
                <!-- Referral Section -->
                <div class="mt-8 pt-6 border-t border-white/10">
                    <h4 class="text-lg font-bold text-white mb-4">Your Referral Code</h4>
                    <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg">
                        <div>
                            <p class="font-mono text-lg font-bold text-white">CARD<?php echo strtoupper(substr(md5($userId), 0, 6)); ?></p>
                            <p class="text-gray-400 text-sm">Share this code with friends</p>
                        </div>
                        <button onclick="copyReferralCode()" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors shine-effect">
                            <i class="fas fa-copy mr-2"></i> Copy
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Points History -->
            <div class="glass-effect rounded-2xl p-6 card-hover">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-white flex items-center">
                        <i class="fas fa-history text-purple-400 mr-3"></i>
                        Points History
                    </h3>
                    <span class="text-gray-300 text-sm">Last 50 transactions</span>
                </div>
                
                <div class="space-y-3 max-h-96 overflow-y-auto">
                    <?php if (empty($pointsHistory)): ?>
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-gray-700/50 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-star text-gray-400 text-xl"></i>
                            </div>
                            <p class="text-gray-400 text-lg mb-2">No points history yet</p>
                            <p class="text-gray-500 text-sm">Start earning points by submitting gift cards</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($pointsHistory as $point): ?>
                            <div class="history-item flex items-center justify-between p-4 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-lg <?php echo $point['points_type'] === 'earned' ? 'bg-green-500/20' : 'bg-red-500/20'; ?> flex items-center justify-center mr-4">
                                        <i class="fas <?php echo $point['points_type'] === 'earned' ? 'fa-plus text-green-400' : 'fa-minus text-red-400'; ?>"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-white"><?php echo htmlspecialchars($point['description'] ?: ucfirst(str_replace('_', ' ', $point['source_type']))); ?></p>
                                        <p class="text-gray-400 text-sm"><?php echo formatDate($point['created_at'], 'M d, Y H:i'); ?></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-lg <?php echo $point['points_type'] === 'earned' ? 'text-green-400' : 'text-red-400'; ?>">
                                        <?php echo $point['points_type'] === 'earned' ? '+' : '-'; ?><?php echo number_format($point['points']); ?>
                                    </p>
                                    <span class="points-badge <?php echo $point['points_type'] === 'earned' ? 'points-earned' : 'points-spent'; ?>">
                                        <?php echo ucfirst($point['points_type']); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <!-- Points Summary -->
                <div class="mt-6 pt-6 border-t border-white/10">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-2xl font-bold text-green-400">
                                <?php
                                    $earned = 0;
                                    foreach($pointsHistory as $p) {
                                        if($p['points_type'] === 'earned') $earned += $p['points'];
                                    }
                                    echo number_format($earned);
                                ?>
                            </p>
                            <p class="text-gray-400 text-sm">Total Earned</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-red-400">
                                <?php
                                    $spent = 0;
                                    foreach($pointsHistory as $p) {
                                        if($p['points_type'] === 'spent') $spent += $p['points'];
                                    }
                                    echo number_format($spent);
                                ?>
                            </p>
                            <p class="text-gray-400 text-sm">Total Spent</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Redeem Section -->
        <div class="mt-8 glass-effect rounded-2xl p-6 card-hover">
            <h3 class="text-2xl font-bold text-white mb-6 flex items-center">
                <i class="fas fa-gift text-purple-400 mr-3"></i>
                Redeem Your Points
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center p-6 bg-white/5 rounded-lg border border-white/10">
                    <div class="w-16 h-16 bg-blue-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-money-bill-wave text-blue-400 text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-bold text-white mb-2">Cash Bonus</h4>
                    <p class="text-gray-300 text-sm mb-4">Convert points to cash</p>
                    <p class="text-blue-400 font-bold mb-4">1,000 pts = ₦100</p>
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg transition-colors <?php echo $rewardPoints >= 1000 ? 'shine-effect' : 'opacity-50 cursor-not-allowed'; ?>">
                        Redeem Now
                    </button>
                </div>
                
                <div class="text-center p-6 bg-white/5 rounded-lg border border-white/10">
                    <div class="w-16 h-16 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bolt text-green-400 text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-bold text-white mb-2">Trade Bonus</h4>
                    <p class="text-gray-300 text-sm mb-4">Extra on your next trade</p>
                    <p class="text-green-400 font-bold mb-4">500 pts = +2% Bonus</p>
                    <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg transition-colors <?php echo $rewardPoints >= 500 ? 'shine-effect' : 'opacity-50 cursor-not-allowed'; ?>">
                        Redeem Now
                    </button>
                </div>
                
                <div class="text-center p-6 bg-white/5 rounded-lg border border-white/10">
                    <div class="w-16 h-16 bg-purple-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-crown text-purple-400 text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-bold text-white mb-2">VIP Upgrade</h4>
                    <p class="text-gray-300 text-sm mb-4">Unlock premium features</p>
                    <p class="text-purple-400 font-bold mb-4">5,000 pts = VIP Status</p>
                    <button class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-lg transition-colors <?php echo $rewardPoints >= 5000 ? 'shine-effect' : 'opacity-50 cursor-not-allowed'; ?>">
                        Upgrade Now
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Security badges -->
    <div class="absolute bottom-6 left-0 right-0 flex justify-center space-x-6 text-white/70 text-sm z-10">
        <div class="flex items-center">
            <i class="fas fa-shield-alt text-green-400 mr-2"></i>
            <span>Secure Rewards</span>
        </div>
        <div class="flex items-center">
            <i class="fas fa-bolt text-yellow-400 mr-2"></i>
            <span>Instant Redemption</span>
        </div>
    </div>

    <script>
        function copyReferralCode() {
            const referralCode = 'CARD<?php echo strtoupper(substr(md5($userId), 0, 6)); ?>';
            navigator.clipboard.writeText(referralCode).then(() => {
                // Show temporary feedback
                const button = event.target;
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check mr-2"></i> Copied!';
                button.classList.remove('bg-purple-600', 'hover:bg-purple-700');
                button.classList.add('bg-green-600');
                
                setTimeout(() => {
                    button.innerHTML = originalHTML;
                    button.classList.remove('bg-green-600');
                    button.classList.add('bg-purple-600', 'hover:bg-purple-700');
                }, 2000);
            }).catch(err => {
                alert('Failed to copy referral code');
            });
        }

        // Add subtle animations to cards
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.card-hover');
            
            cards.forEach((card, index) => {
                // Stagger animation
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>