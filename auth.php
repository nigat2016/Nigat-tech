<?php
require_once 'config.php';

// Admin login function
function adminLogin($username, $password) {
    // Simple check for password "root123"
    if($username === 'admin' && $password === 'root123') {
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_name'] = 'Admin';
        $_SESSION['admin_username'] = 'admin';
        return true;
    }
    return false;
}

// Check if user is admin
function requireAdmin() {
    if(!isLoggedIn()) {
        redirect(ADMIN_URL . 'index.php');
    }
}

// Logout function
function adminLogout() {
    session_destroy();
    redirect(SITE_URL . 'admin/');
}
?>