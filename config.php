<?php
// Database configuration for XAMPP
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'root123');  // XAMPP default is empty
define('DB_NAME', 'nigat_tech_db');

// Site configuration
define('SITE_NAME', 'Nigat Tech');
define('SITE_URL', 'http://localhost/nigat-tech/');
define('ADMIN_URL', 'http://localhost/nigat-tech/admin/');

// File upload paths
define('UPLOAD_BLOG', 'assets/images/uploads/blog/');
define('UPLOAD_LOGO', 'assets/images/uploads/logos/');
define('UPLOAD_PROMO', 'assets/images/uploads/promotions/');

// Create database connection
function getDB() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    return $conn;
}

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Basic security functions
function sanitize($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input);
    return $input;
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function redirect($url) {
    header("Location: $url");
    exit();
}

// Modified login function for password "root123"
function adminLoginSimple($username, $password) {
    if($username === 'admin' && $password === 'root123') {
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_name'] = 'Admin';
        $_SESSION['admin_username'] = 'admin';
        return true;
    }
    return false;
}
?>