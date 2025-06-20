<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not a student
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'student') {
    header("Location: login");
    exit();
}

$studentName = $_SESSION['name'] ?? "John Smith";
$studentUsername = strtolower(str_replace(" ", "", $studentName));
$initials = implode('', array_map(fn($n) => $n[0], explode(" ", $studentName)));

// Determine active page from routing
$activePage = $_GET['request_site'] ?? 'home';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            min-height: 100vh;
        }
        .content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .main-content {
            flex: 1;
            background-color: #f9fafb;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="w-64 border-r border-gray-200 bg-white">
        <div class="px-6 py-6 border-b border-gray-200">
            <h1 class="text-xl font-bold text-gray-900">
                Student <span class="text-blue-600">Dashboard</span>
            </h1>
        </div>

        <nav class="flex flex-col justify-between h-[calc(100%-76px)]">
            <ul class="space-y-1 py-4">
                <?php
                $menu = [
                    'home' => 'Dashboard',
                    'schedule' => 'View Schedule',
                    'registration' => 'Subject Registration',
                    'settings' => 'Settings'
                ];
                foreach ($menu as $key => $label): ?>
                    <li>
                        <a href="index.php?request_site=<?= $key ?>" class="flex items-center space-x-2 w-full px-6 py-3 text-left <?= $activePage === $key ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:bg-gray-100' ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18M9 6h6M9 18h6" />
                            </svg>
                            <span><?= $label ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <ul class="border-t border-gray-200 py-4">
                <li>
                    <a href="index.php?request_site=logout" class="flex items-center space-x-2 w-full px-6 py-3 text-left text-gray-700 hover:bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <!-- Main Section -->
    <div class="content-wrapper">
        <!-- Header -->
        <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between">
            <div class="flex-1">
                <div class="relative max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                    <input
                        type="text"
                        placeholder="Search..."
                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 sm:text-sm"
                    />
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <span class="text-blue-600">@<?= $studentUsername; ?></span>
                <div class="bg-blue-600 text-white font-medium flex h-10 w-10 rounded-full items-center justify-center">
                    <?= $initials; ?>
                </div>
            </div>
        </header>

        <!-- Main content is handled by index.php's require system -->
        <main class="main-content px-6 py-4">
            <h2 class="text-2xl font-semibold text-gray-800">Welcome back, <?= htmlspecialchars($studentName); ?>!</h2>
            <p class="text-gray-600 mt-2">Use the sidebar to navigate through your dashboard.</p>
        </main>
    </div>
</body>
</html>
