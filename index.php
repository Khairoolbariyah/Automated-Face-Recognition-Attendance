<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/database/database_connection.php";
require_once __DIR__ . "/resources/lib/php_functions.php";

// Simpan laman semasa jika POST berlaku
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['request_site'])) {
    $_SESSION['last_request_site'] = $_GET['request_site'];
}

// Guna balik request_site terakhir jika tak ada dalam GET
$request_site = isset($_GET['request_site']) 
    ? $_GET['request_site'] 
    : ($_SESSION['last_request_site'] ?? 'home');

// Handle logout
if ($request_site === "logout") {
    session_destroy();
    header("Location: login");
    exit();
}

// Check user session
$logged_in = user();
$public_pages = [
    'login',
    'signup_select',
    'student_signup',
    'lecturer_signup',
    'auth/forgot_password',
    'auth/reset_password'
];

if (!$logged_in && !in_array($request_site, $public_pages)) {
    $request_site = "login";
}


// Tentukan laluan fail
$path = __DIR__ . "/resources/pages/";
$page_path = $logged_in
    ? $path . "$logged_in->role/$request_site.php"
    : $path . "$request_site.php";

// Load fail page
if (file_exists($page_path)) {
    require $page_path;
} else {
    require "{$path}404.php";
}

// Bersihkan error session
if (isset($_SESSION['errors'])) {
    unset($_SESSION['errors']);
}
