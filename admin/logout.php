<?php
require_once __DIR__ . '/../config/helpers.php';

if (isset($_SESSION['admin_id'])) {
    log_activity('Admin', $_SESSION['admin_id'], 'Admin Logout', 'Logged out.');
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_name']);
}
set_flash('success', 'Admin session logged out.');
redirect(ADMIN_URL . 'login.php');
