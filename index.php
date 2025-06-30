<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/database/database_connection.php";
require_once __DIR__ . "/resources/lib/php_functions.php";

// Save last request if POST and request_site is set
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['request_site'])) {
    $_SESSION['last_request_site'] = $_GET['request_site'];
}

// Get current requested page
$request_site = isset($_GET['request_site']) 
    ? $_GET['request_site'] 
    : ($_SESSION['last_request_site'] ?? 'home');

// Handle logout
if ($request_site === "logout") {
    session_destroy();
    header("Location: index.php?request_site=login");
    exit();
}

// Check user session
$logged_in = user();

// Pages that can be accessed without login
$public_pages = [
    'login',
    'signup_select',
    'auth/forgot_password',
    'auth/reset_password',
    'student_signup',
    'lecturer_signup'
];

// Base path for page loading
$base_path = __DIR__ . "/resources/pages/";

// Determine full path of the requested page
if (in_array($request_site, $public_pages)) {
    // Case ①: Public page — load directly
    $page_path = $base_path . $request_site . ".php";

} elseif ($logged_in) {
    // Case ②: Logged-in user — load based on role
    $page_path = $base_path . $logged_in->role . "/" . $request_site . ".php";

} else {
    // Case ③: Not logged in and not public — redirect to login
    $page_path = $base_path . "login.php";
}

// Debug: uncomment to see the path being loaded
// echo "<pre>Loading file: $page_path</pre>";

// Load the requested page or 404
if (file_exists($page_path)) {
    require $page_path;
} else {
    require $base_path . "404.php";
}

// Clear session error after page load
unset($_SESSION['errors']);
