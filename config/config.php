<?php
/**
 * CardSwapHub Configuration File
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'cardswaphub');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
define('APP_NAME', 'CardSwapHub');
define('APP_URL', 'https://belkin-permission-consultation-coalition.trycloudflare.com/cardswaphubs');
define('APP_TIMEZONE', 'Africa/Lagos');

// Security Configuration
define('ENCRYPTION_KEY', '6FdmQ92Kj4pB8xT9WcE37uLvGHqZ1PSt'); // Change this to a random 32-character string
define('SESSION_LIFETIME', 3600); // 1 hour in seconds
define('SESSION_NAME', 'CSH_SESSION');
define('COOKIE_SECURE', false); // Set to true in production with HTTPS
define('COOKIE_HTTPONLY', true);
define('COOKIE_SAMESITE', 'Strict');

// Password Configuration
define('PASSWORD_MIN_LENGTH', 8);
define('BCRYPT_COST', 12);

// Email Configuration
define('SMTP_HOST', 'smtppro.zoho.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'no-reply@cardswaphub.xyz'); // Change this
define('SMTP_PASS', 'Suh@k2ko0'); // Change this
define('SMTP_FROM_EMAIL', 'no-reply@cardswaphub.xyz');
define('SMTP_FROM_NAME', 'CardSwapHub');

// API Configuration
define('PAYSTACK_SECRET_KEY', 'sk_live_4ba50286a8cb6ec43d38ba4fefd0a2e1748b1d4f'); // put TEST key here
define('PAYSTACK_PUBLIC_KEY', 'pk_live_4ba50286a8cb6ec43d38ba4fefd0a2e1748b1d4f'); // Paystack public key for frontend (replace with your actual public key)
define('PAYSTACK_RESOLVE_URL', 'https://api.paystack.co/bank/resolve');

// Flutterwave Configuration
define('FLUTTERWAVE_SECRET_KEY', 'FLWSECK-a5d74d1d6efc8eb3a6d8454f8f467078-19a9c795df8vt-X'); // Add your Flutterwave secret key here
define('FLUTTERWAVE_PUBLIC_KEY', 'FLWPUBK-8120576b4e3581314bf278bc2688eac2-X'); // Add your Flutterwave public key here (optional, for future use)
define('FLUTTERWAVE_API_URL', 'https://api.flutterwave.com/v3');
// File Upload Configuration
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_MAX_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/jpg', 'image/gif']);

// Reward Points Configuration
define('POINTS_PER_SUBMISSION', 10);
define('POINTS_PER_REDEMPTION', 50);
define('POINTS_PER_REFERRAL', 100);

// 2FA Configuration
define('TFA_ISSUER', 'CardSwapHub');

// Bill Payment Markup Configuration
// Fixed markup amount (added to cost price)
define('BILL_FIXED_MARKUP', 20.00); // e.g., +₦20

// Percentage markup (percentage of cost price)
define('BILL_PERCENTAGE_MARKUP', 5.00); // e.g., +5%

// Enable/disable markup (set to false to disable markup)
define('BILL_MARKUP_ENABLED', true);

// Error Reporting (Set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set(APP_TIMEZONE);

