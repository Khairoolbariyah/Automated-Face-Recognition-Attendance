<?php
require_once __DIR__ . "/database/database_connection.php";
require_once __DIR__ . "/resources/lib/php_functions.php";

$request_site = isset($_GET['request_site']) ? $_GET['request_site'] : 'home';

session_start();

if ($request_site === "logout") {
    session_destroy();
    header("Location: login");
    exit();
}

$logged_in = user();

// Allow public pages even when not logged in
$public_pages = ['login', 'signup_select', 'student_signup', 'lecturer_signup', 'auth/forgot_password', 'auth/reset_password'];

if (!$logged_in && !in_array($request_site, $public_pages)) {
    $request_site = "login";
}

$path = __DIR__ . "/resources/pages/";

if ($logged_in) {
    $page_path = $path . "$logged_in->role/$request_site.php";
} else {
    $page_path = $path . "$request_site.php";
}

if (file_exists($page_path)) {
    require $page_path;
} else {
    require "{$path}404.php";
}

if (isset($_SESSION['errors'])) {
    unset($_SESSION['errors']);
}
