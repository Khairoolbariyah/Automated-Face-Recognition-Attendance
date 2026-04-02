<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../../database/database_connection.php';

if (!isset($_SESSION['user']['id']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: /IDP-AUTOMATED-ATTENDANCE/index.php?request_site=login");
    exit();
}

$studentId = $_SESSION['user']['id'];
$studentName = $_SESSION['user']['name'] ?? "Student";

// Get sessions
$sessions = $pdo->query("SELECT DISTINCT session_name FROM tblcourseregistration ORDER BY session_name DESC")->fetchAll(PDO::FETCH_COLUMN);
$selectedSession = $_GET['session_name'] ?? '';
$selectedCourse = $_GET['course_id'] ?? '';

$courses = [];
$units = [];

if ($selectedSession) {
    $stmt = $pdo->prepare("SELECT DISTINCT course_id FROM tblcourseregistration WHERE session_name = ?");
    $stmt->execute([$selectedSession]);
    $courseIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
    if ($courseIds) {
        $in  = str_repeat('?,', count($courseIds) - 1) . '?';
        $stmt = $pdo->prepare("SELECT Id, name FROM tblcourse WHERE Id IN ($in)");
        $stmt->execute($courseIds);
        $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

if ($selectedSession && $selectedCourse) {
    $stmt = $pdo->prepare("SELECT * FROM tblunit WHERE courseID = ?");
    $stmt->execute([$selectedCourse]);
    $units = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="resources/images/logo/attnlg.png" rel="icon">
    <title>Course Registration</title>
    <link rel="stylesheet" href="resources/assets/css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css" rel="stylesheet">
    <style> 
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

        table.unit-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table.unit-table th, table.unit-table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        table.unit-table th {
            background-color: #5073fb;
            color: white;
        }

        table.unit-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>

<body>

<?php include 'resources\pages\student\include\topbar.php'; ?>

<section class="main">
<?php include 'resources\pages\student\include\sidebar.php'; ?>

    <main>
        <section class="main--content">
            <h2 style="margin-top: 50px;">Course Registration</h2>

            <?php if (isset($_GET['status'])): ?>
                <div class="alert <?= $_GET['status'] === 'success' ? 'success' : 'error' ?>">
                    <?= htmlspecialchars($_GET['message'] ?? ($_GET['status'] === 'success' ? 'Registration successful!' : 'Something went wrong.')) ?>
                </div>
            <?php endif; ?>

            <form method="get" action="">
                <label for="session">Select Session:</label>
                <select name="session_name" id="session" onchange="this.form.submit()">
                    <option value="">-- Select Session --</option>
                    <?php foreach ($sessions as $session): ?>
                        <option value="<?= $session ?>" <?= ($selectedSession == $session) ? 'selected' : '' ?>>
                            <?= $session ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <?php if ($selectedSession): ?>
                    <label for="course">Select Program:</label>
                    <select name="course_id" id="course" onchange="this.form.submit()">
                        <option value="">-- Select Program --</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?= $course['Id'] ?>" <?= ($selectedCourse == $course['Id']) ? 'selected' : '' ?>>
                                <?= $course['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </form>

            <?php if ($selectedSession && $selectedCourse && count($units) > 0): ?>
                <form action="index.php?request_site=processreg" method="post">
                    <input type="hidden" name="session_name" value="<?= $selectedSession ?>">
                    <input type="hidden" name="course_id" value="<?= $selectedCourse ?>">
                    <h3>Available Courses:</h3>
                    <table class="unit-table">
                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>Course Code</th>
                                <th>Course Name</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($units as $unit): ?>
                            <tr>
                                <td><input type="checkbox" name="unit_ids[]" value="<?= $unit['Id'] ?>"></td>
                                <td><?= htmlspecialchars($unit['unitCode']) ?></td>
                                <td><?= htmlspecialchars($unit['name']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <br>
                    <button type="submit" class="btn btn-primary">Register Selected Courses</button>
                </form>
            <?php elseif ($selectedCourse): ?>
                <p>No courses found for the selected program.</p>
            <?php endif; ?>
        </section>
    </main>
</section>

<script>
document.querySelector('.menu')?.addEventListener('click', function () {
    document.querySelector('.sidebar')?.classList.toggle('active');
    document.querySelector('main')?.classList.toggle('active');
});

document.addEventListener("DOMContentLoaded", function () {
    const currentUrl = window.location.href;
    const links = document.querySelectorAll('.sidebar a');
    links.forEach(function (link) {
        if (link.href === currentUrl) {
            link.id = 'active--link';
        }
    });
});
</script>

</body>
</html>
