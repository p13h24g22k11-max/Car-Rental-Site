<?php
require_once __DIR__ . '/../config/helpers.php';

// Auth session enforcement helper
function check_user_session() {
    if (!is_user_logged_in()) {
        set_flash('error', 'Session expired. Please login again.');
        redirect(BASE_URL . 'login.php');
    }
}

function check_admin_session() {
    if (!is_admin_logged_in()) {
        set_flash('error', 'Admin access restricted. Please login.');
        redirect(ADMIN_URL . 'login.php');
    }
}
