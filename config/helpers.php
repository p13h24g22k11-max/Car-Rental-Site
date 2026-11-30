<?php
require_once __DIR__ . '/db.php';

// Security sanitization helper
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Redirect helper — cleans output buffer before sending Location header
// so redirect always works even if HTML was already buffered by includes.
function redirect($url) {
    if (ob_get_level()) {
        ob_end_clean();
    }
    header("Location: " . $url);
    exit;
}

// Set Flash Message
function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type, // 'success', 'error', 'warning', 'info'
        'message' => $message
    ];
}

// Get and clear Flash Message
function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Format Currency
function format_price($amount) {
    return CURRENCY_SYMBOL . number_format((float)$amount, 2);
}

// CSRF Token Protection
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        set_flash('error', 'Invalid security token. Please try again.');
        return false;
    }
    return true;
}

// Auth Checks
function is_user_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_logged_user() {
    if (!is_user_logged_in()) return null;
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function require_user_login() {
    if (!is_user_logged_in()) {
        set_flash('warning', 'Please login to access your account.');
        redirect(BASE_URL . 'login.php');
    }
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

function get_logged_admin() {
    if (!is_admin_logged_in()) return null;
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    return $stmt->fetch();
}

function require_admin_login() {
    if (!is_admin_logged_in()) {
        set_flash('warning', 'Admin authentication required.');
        redirect(ADMIN_URL . 'login.php');
    }
}

// Upload File Helper
function upload_image($file, $folder = 'cars') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($file_ext, $allowed_extensions)) {
        return false;
    }

    $target_dir = UPLOAD_PATH . $folder . '/';
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $new_filename = uniqid($folder . '_') . '.' . $file_ext;
    $target_file = $target_dir . $new_filename;

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        // Return subfolder-prefixed path (e.g. "cars/cars_abc123.jpg")
        // so the DB stores the full relative path and display URLs resolve correctly
        // to BASE_URL . 'assets/images/cars/cars_abc123.jpg'
        return $folder . '/' . $new_filename;
    }

    return false;
}

// Fetch Global Settings
function get_site_settings() {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM settings WHERE id = 1");
    $settings = $stmt->fetch();
    if (!$settings) {
        return [
            'company_name' => 'GoDrive Car Rentals',
            'phone' => '+1 (800) 463-7483',
            'email' => 'support@godrive.com',
            'address' => '100 Luxury Drive, Fleet Tower',
            'logo' => 'logo.jpg',
            'favicon' => 'favicon.ico',
            'footer_text' => 'Premier luxury car rentals.',
            'facebook' => '#', 'twitter' => '#', 'instagram' => '#', 'linkedin' => '#',
            'map_iframe' => ''
        ];
    }
    return $settings;
}

// Audit Logger
function log_activity($user_type, $user_id, $action, $details = '') {
    try {
        $db = getDB();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $stmt = $db->prepare("INSERT INTO activity_logs (user_type, user_id, action, details, ip_address) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_type, $user_id, $action, $details, $ip]);
    } catch (Exception $e) {
        // Silent catch for activity logging
    }
}
