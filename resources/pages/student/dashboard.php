home.php

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: index.php');
    exit();
}

$studentName = $_SESSION['user']['name'] ?? "Student";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Icons and Styles -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="/IDP-AUTOMATED-ATTENDANCE/resources/assets/css/styles.css" rel="stylesheet">
    <style>
        body, html {
            margin: 0;
            padding: 0;
        }
        .container {
            display: flex;
        }
        .sidebar {
            width: 240px;
            background: #1e1e2f;
            color: white;
            min-height: 100vh;
            padding-top: 20px;
            position: fixed;
        }
        .sidebar--items, .sidebar--bottom-items {
            list-style: none;
            padding: 0;
        }
        .sidebar--items li a, .sidebar--bottom-items li a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 20px;
        }
        .sidebar--items li a:hover, .sidebar--bottom-items li a:hover, #active--link {
            background-color: #2a2a40;
            border-left: 4px solid #00b894;
        }
        .sidebar--item {
            margin-left: 10px;
        }
        main {
            margin-left: 240px;
            flex-grow: 1;
            background: #f4f4f4;
            min-height: 100vh;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            background: #fff;
            border-bottom: 1px solid #ccc;
        }
        .header .logo h2 {
            margin: 0;
            font-size: 20px;
        }
        .menu {
            cursor: pointer;
            font-size: 24px;
        }
        .main--content {
            padding: 24px;
        }
        select, input[type="checkbox"], button {
            font-size: 16px;
        }
        form label {
            display: block;
            margin: 10px 0 5px;
        }
        form button {
            margin-top: 15px;
            padding: 8px 16px;
            background: #00b894;
            color: white;
            border: none;
            cursor: pointer;
        }
        .btn-primary:hover {
            background: #019875;
        }
        .alert {
            padding: 10px;
            margin-bottom: 10px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <ul class="sidebar--items">
            <li>
                <a href="home">
                    <span class="icon icon-1"><i class="ri-dashboard-line"></i></span>
                    <span class="sidebar--item">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="registration">
                    <span class="icon icon-1"><i class="ri-map-pin-line"></i></span>
                    <span class="sidebar--item">Register Courses</span>
                </a>
            </li>
            <li>
                <a href="schedule">
                    <span class="icon icon-1"><i class="ri-calendar-line"></i></span>
                    <span class="sidebar--item">View Schedule</span>
                </a>
            </li>
        </ul>
        <ul class="sidebar--bottom-items">
            <li>
                <a href="logout">
                    <span class="icon icon-2"><i class="ri-logout-box-r-line"></i></span>
                    <span class="sidebar--item">Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Section -->
    <main>
        <!-- Topbar -->
        <section class="header">
            <div class="logo">
                <i class="ri-menu-line icon icon-0 menu"></i>
                <h2>i-FACE Attendance</h2>
            </div>
            <div class="notification--profile">
                <div class="picon lock">@ <?= htmlspecialchars($studentName) ?></div>
                <div class="picon profile">
                    <img src="/IDP-AUTOMATED-ATTENDANCE/resources/images/user.png" alt="Profile"
                         style="width: 40px; height: 40px; border-radius: 50%;">
                </div>
            </div>
        </section>

        <section class="main">
            <div class="main--content">
                <h2 style="margin-top: 20px;">Welcome back, <?= htmlspecialchars($studentName); ?>!</h2>
                <p>This is your student dashboard homepage. Use the sidebar to navigate through your options.</p>
            </div>
        </section>
    </main>
</div>

<!-- Optional JS for sidebar toggle -->
<script src="/IDP-AUTOMATED-ATTENDANCE/resources/assets/js/active_link.js"></script>
</body>
</html>
