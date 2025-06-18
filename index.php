<?php
require_once __DIR__ . "/database/database_connection.php";
require_once __DIR__ . "/resources/lib/php_functions.php";

//we get the request url and store it in a variable $request_site
$request_site = isset($_GET['request_site']) ? $_GET['request_site'] : 'home';

session_start();


if ($request_site === "logout") {
  session_destroy();
  header("Location: login");
  exit();
}


$logged_in = user();

<<<<<<< HEAD
// Allow public pages even when not logged in
$public_pages = ['login', 'signup_select', 'auth/forgot_password', 'auth/reset_password', 'student_signup', 'lecturer_signup'];
=======
$public_pages = ['login', 'signup_select', 'student_signup', 'lecturer_signup', 'auth/forgot_password', 'auth/reset_password'];
>>>>>>> cebfb550975c676a79b9f7b304dc054003f9ff29

if (!$logged_in && !in_array($request_site, $public_pages)) {
    $request_site = "login";
}


<<<<<<< HEAD
=======

// Tentukan laluan fail
>>>>>>> cebfb550975c676a79b9f7b304dc054003f9ff29
$path = __DIR__ . "/resources/pages/";
//path to pages 
if ($logged_in) {
  //we check the role of logged in user and construct link to either administrator or lecture folder
  $page_path = $path . "$logged_in->role/$request_site.php";
} else {
  $page_path =  $path . "$request_site.php";
}

// echo $page_path;
if (file_exists($page_path)) {
  require $page_path;
} else {
  require "{$path}404.php";
}



// unsetting the errors after they have been displayed
if (isset($_SESSION['errors'])) {
  unset($_SESSION['errors']);
}
