<?php
/**
 * Site Configuration File
 * Yuva Samaj Sewa Rautahat
 */

// Site Information
define('SITE_NAME', 'Yuva Samaj Sewa Rautahat');
define('SITE_TAGLINE', 'Empowering Youth • Serving Community • Creating Impact');

// Auto-detect site URL (works for both localhost and production)
$server_port = $_SERVER['SERVER_PORT'] ?? 80;
$is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $server_port == 443;
$protocol = $is_https ? "https://" : "http://";
$domain = $_SERVER['HTTP_HOST'] ?? 'localhost';
$script_name = $_SERVER['SCRIPT_NAME'] ?? '';
$path = $script_name ? str_replace(basename($script_name), '', $script_name) : '/';
define('SITE_URL', $protocol . $domain . $path);

// Contact Information
define('CONTACT_EMAIL', 'info@yuvasamajsewarautahat.org.np');
define('CONTACT_ADDRESS', 'Gadhimai-6, Rautahat, Nepal');
define('FACEBOOK_URL', 'https://www.facebook.com/profile.php?id=61565775153485');
define('CONTACT_PHONE', '+977 9741736910');

// SMTP (Zoho Mail)
define('SMTP_HOST', 'smtp.zoho.com');
define('SMTP_PORT', 465);
define('SMTP_ENCRYPTION', 'ssl'); // ssl or tls
define('SMTP_USERNAME', 'info@yuvasamajsewarautahat.org.np');
define('SMTP_PASSWORD', 'j-guW1yw'); // consider moving to env on production
define('SMTP_FROM_NAME', 'Yuva Samaj Sewa Rautahat');
// Bank Details
define('BANK_NAME', 'Siddhartha Bank Limited');
define('ACCOUNT_NAME', 'Yuva Samaj Sewa Rautahat');
define('ACCOUNT_NUMBER', '55509176736');
define('BANK_BRANCH', 'Tinkune Branch');

// SEO Defaults
define('DEFAULT_DESCRIPTION', 'Yuva Samaj Sewa Rautahat is a registered youth-led NGO dedicated to community development, education, digital literacy, drug awareness, and social empowerment in Rautahat, Nepal.');
define('DEFAULT_KEYWORDS', 'NGO Nepal, Youth Organization, Community Development, Education, Digital Literacy, Drug Awareness, Rautahat, Social Empowerment');

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');

// Error Reporting (Production Mode - Errors logged but not displayed)
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/data/error.log');

// Timezone
date_default_timezone_set('Asia/Kathmandu');

// Admin Configuration
define('ADMIN_USERNAME', 'Rautahatsewasamajyuva@gmail.com');
define('ADMIN_PASSWORD', 'Rautahat@2024');
define('ADMIN_DATA_DIR', __DIR__ . '/data');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

