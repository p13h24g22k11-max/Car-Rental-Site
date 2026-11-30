<?php
require_once __DIR__ . '/config/helpers.php';
if (isset($_SESSION['user_id'])) {
    log_activity('User', $_SESSION['user_id'], 'Logout', 'Logged out.');
    unset($_SESSION['user_id']);
    unset($_SESSION['user_name']);
}
set_flash('success', 'Logged out successfully.');
redirect(BASE_URL . 'index.php');
