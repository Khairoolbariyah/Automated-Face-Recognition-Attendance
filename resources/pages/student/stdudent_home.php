
<?php
// Start the session to manage user authentication
session_start();

// Check if user is logged in, redirect to login page if not
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'student') {
    header("Location: login.php");
    exit();
}

// Get student information - in a real app, this would come from your database
$studentName = $_SESSION['name'] ?? "John Smith";
$studentUsername = strtolower(str_replace(" ", "", $studentName));
$initials = "";
$names = explode(" ", $studentName);
foreach ($names as $name) {
    $initials .= $name[0];
}

// Get the current page from the URL parameter or default to dashboard
$activePage = $_GET['page'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard</title>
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
    <!-- Sidebar Menu -->
    <aside class="w-64 border-r border-gray-200 bg-white">
        <div class="px-6 py-6 border-b border-gray-200">
            <h1 class="text-xl font-bold text-gray-900">
                Student <span class="text-blue-600">Dashboard</span>
            </h1>
        </div>

        <nav class="flex flex-col justify-between h-[calc(100%-76px)]">
            <ul class="space-y-1 py-4">
                <li>
                    <a href="?page=dashboard" class="flex items-center space-x-2 w-full px-6 py-3 text-left <?php echo $activePage === 'dashboard' ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:bg-gray-100'; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="?page=schedule" class="flex items-center space-x-2 w-full px-6 py-3 text-left <?php echo $activePage === 'schedule' ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:bg-gray-100'; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>View Schedule</span>
                    </a>
                </li>
                <li>
                    <a href="?page=registration" class="flex items-center space-x-2 w-full px-6 py-3 text-left <?php echo $activePage === 'registration' ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:bg-gray-100'; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                        <span>Subject Registration</span>
                    </a>
                </li>
            </ul>

            <ul class="border-t border-gray-200 py-4">
                <li>
                    <a href="?page=settings" class="flex items-center space-x-2 w-full px-6 py-3 text-left <?php echo $activePage === 'settings' ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:bg-gray-100'; ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                        </svg>
                        <span>Settings</span>
                    </a>
                </li>
                <li>
                    <a href="logout.php" class="flex items-center space-x-2 w-full px-6 py-3 text-left text-gray-700 hover:bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <div class="content-wrapper">
        <!-- Header with search and user profile -->
        <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between">
            <div class="flex-1">
                <div class="relative max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                    <input
                        type="text"
                        placeholder="Search..."
                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 sm:text-sm"
                    />
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <span class="text-blue-600">@<?php echo $studentUsername; ?></span>
                <div class="relative">
                    <div class="bg-blue-600 text-white font-medium flex h-10 w-10 rounded-full items-center justify-center">
                        <?php echo $initials; ?>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main content based on active page -->
        <main class="main-content">
            <?php
            // Include the appropriate content based on active page
            switch ($activePage) {
                case 'schedule':
                    include 'schedule_content.php';
                    break;
                case 'registration':
                    include 'registration_content.php';
                    break;
                case 'settings':
                    include 'settings_content.php';
                    break;
                default:
                    include 'dashboard_content.php';
                    break;
            }
            ?>
        </main>
    </div>

    <script>
        // You can add JavaScript functionality here apa apa
        document.addEventListener('DOMContentLoaded', function() {
            // Example: Add active class to current nav item
            const currentPath = window.location.search || '?page=dashboard';
            const navItems = document.querySelectorAll('nav a');
            
            navItems.forEach(item => {
                if (item.getAttribute('href') === currentPath) {
                    item.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>


