<?php
/**
 * Utility Functions
 * Yuva Samaj Sewa Rautahat
 */

/**
 * Sanitize output to prevent XSS attacks
 */
function sanitize_output($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize input data
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validate email address
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Get current page name
 */
function get_current_page() {
    return basename($_SERVER['PHP_SELF'], '.php');
}

/**
 * Check if page is active
 */
function is_active_page($page) {
    return get_current_page() === $page;
}

/**
 * Send email via Zoho SMTP
 */
function send_email($to, $subject, $message, $reply_to = null) {
    $from_email = SMTP_USERNAME;
    $from_name = SMTP_FROM_NAME;
    $reply_to_email = $reply_to ?: CONTACT_EMAIL;

    $headers = [
        'Date: ' . date('r'),
        'From: ' . format_email_header($from_name, $from_email),
        'To: ' . $to,
        'Reply-To: ' . $reply_to_email,
        'Subject: ' . $subject,
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'X-Mailer: PHP/' . phpversion()
    ];

    $body = implode("\r\n", $headers) . "\r\n\r\n" . $message . "\r\n";

    return smtp_send($from_email, $to, $body);
}

function format_email_header($name, $email) {
    $encoded_name = '=?UTF-8?B?' . base64_encode($name) . '?=';
    return $encoded_name . " <{$email}>";
}

function smtp_send($from, $to, $data) {
    $host = SMTP_HOST;
    $port = SMTP_PORT;
    $encryption = strtolower(SMTP_ENCRYPTION);
    $timeout = 30;

    $remote = $encryption === 'ssl' ? "ssl://{$host}:{$port}" : "{$host}:{$port}";
    $context = stream_context_create([]);
    $connection = @stream_socket_client($remote, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $context);

    if (!$connection) {
        error_log("SMTP connection failed: $errstr ({$errno})");
        return false;
    }

    stream_set_timeout($connection, $timeout);

    try {
        smtp_expect($connection, 220);
        smtp_command($connection, "EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost'), 250);

        if ($encryption === 'tls') {
            smtp_command($connection, "STARTTLS", 220);
            if (!stream_socket_enable_crypto($connection, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new Exception('Failed to start TLS encryption.');
            }
            smtp_command($connection, "EHLO " . ($_SERVER['SERVER_NAME'] ?? 'localhost'), 250);
        }

        smtp_command($connection, "AUTH LOGIN", 334);
        smtp_command($connection, base64_encode(SMTP_USERNAME), 334);
        smtp_command($connection, base64_encode(SMTP_PASSWORD), 235);

        smtp_command($connection, "MAIL FROM:<{$from}>", [250, 251]);

        $recipients = array_map('trim', explode(',', $to));
        foreach ($recipients as $recipient) {
            smtp_command($connection, "RCPT TO:<{$recipient}>", [250, 251]);
        }

        smtp_command($connection, "DATA", 354);
        fwrite($connection, $data . "\r\n.\r\n");
        smtp_expect($connection, 250);
        smtp_command($connection, "QUIT", 221);
        fclose($connection);
        return true;
    } catch (Exception $e) {
        error_log('SMTP Error: ' . $e->getMessage());
        fclose($connection);
        return false;
    }
}

function smtp_command($connection, $command, $expectedCodes) {
    fwrite($connection, $command . "\r\n");
    return smtp_expect($connection, $expectedCodes);
}

function smtp_expect($connection, $expectedCodes) {
    $expected = (array)$expectedCodes;
    $response = '';

    while ($line = fgets($connection, 515)) {
        $response .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }

    $code = (int)substr($response, 0, 3);
    if (!in_array($code, $expected, true)) {
        throw new Exception("Unexpected SMTP response: {$response}");
    }

    return $response;
}

/**
 * Format date in Nepali format
 */
function format_date($date) {
    return date('F j, Y', strtotime($date));
}

/**
 * Check if user is logged in as admin
 */
function is_admin_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Require admin login
 */
function require_admin_login() {
    if (!is_admin_logged_in()) {
        $login_url = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? 'login.php' : 'admin/login.php';
        header('Location: ' . $login_url);
        exit;
    }
}

/**
 * Get data directory path
 */
function get_data_dir() {
    $dir = ADMIN_DATA_DIR;
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    return $dir;
}

/**
 * Read JSON data file
 */
function read_json_file($filename) {
    $filepath = get_data_dir() . '/' . $filename;
    if (file_exists($filepath)) {
        $content = file_get_contents($filepath);
        $data = json_decode($content, true);
        return is_array($data) ? $data : [];
    }
    return [];
}

/**
 * Write JSON data file
 */
function write_json_file($filename, $data) {
    $filepath = get_data_dir() . '/' . $filename;
    $result = file_put_contents($filepath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return $result !== false;
}

