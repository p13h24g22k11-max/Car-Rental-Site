<?php
// Configuration File for GoDrive Car Rental Management System

// Start output buffering unconditionally at the very top.
// This MUST be the first thing that runs to prevent "headers already sent"
// errors when redirect() is called after HTML has been output by includes.
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'godrive');

// App Details & Branding Theme Colors
define('APP_NAME', 'GoDrive Car Rental');
define('COLOR_PRIMARY', '#C8A124');       // Premium Gold
define('COLOR_PRIMARY_HOVER', '#B38E18'); // Dark Gold
define('COLOR_SECONDARY', '#1F252A');     // Charcoal Black
define('COLOR_DARK_BG', '#111827');       // Rich Black
define('COLOR_LIGHT_BG', '#F8F9FA');      // Off White

// Base URLs
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
$script_name = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$base_path = rtrim(str_replace(['/admin', '/auth'], '', $script_name), '/');
$base_url = $protocol . "://" . $host . ($base_path ? $base_path : '');

define('BASE_URL', $base_url . '/');
define('ADMIN_URL', BASE_URL . 'admin/');
define('UPLOAD_PATH', __DIR__ . '/../assets/images/');
define('UPLOAD_URL', BASE_URL . 'assets/images/');
define('CURRENCY_SYMBOL', '$'); // Can be changed to ₹ or €
