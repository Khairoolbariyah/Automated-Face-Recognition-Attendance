<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../../database/database_connection.php';
date_default_timezone_set('Asia/Kuala_Lumpur');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: index.php');
    exit();
}

$studentID = $_SESSION['user']['id'];
$studentName = $_SESSION['user']['name'] ?? "Student";

// Fetch student info
$stmt = $pdo->prepare("SELECT email, phoneNo, profileImage FROM tblstudents WHERE Id = ?");
$stmt->execute([$studentID]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

$profileFolder = '/IDP-AUTOMATED-ATTENDANCE/resources/uploads/profile/';
$defaultProfileImage = '/IDP-AUTOMATED-ATTENDANCE/resources/images/user2.png';
$profileImagePath = $student['profileImage'] ?? '';
$profileImage = !empty($profileImagePath) && file_exists($_SERVER['DOCUMENT_ROOT'] . $profileFolder . $profileImagePath)
    ? $profileFolder . $profileImagePath
    : $defaultProfileImage;

// Fetch registered units
$query = "
    SELECT u.unitCode, u.name AS unitName, su.date_registered, cr.session_name
    FROM student_units su
    JOIN tblunit u ON su.unit_code = u.unitCode
    LEFT JOIN tblcourseregistration cr ON u.unitCode = cr.unit_code
    WHERE su.student_id = ?
    GROUP BY u.unitCode, u.name, su.date_registered, cr.session_name
    ORDER BY u.unitCode
";
$stmt = $pdo->prepare($query);
$stmt->execute([$studentID]);
$units = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="resources/images/logo/attnlg.png" rel="icon">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="resources/assets/css/styles.css">
    <script defer src="resources/assets/javascript/face_logics/face-api.min.js"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css" rel="stylesheet">
    <style>

        .welcome-card-grid {
            background: rgba(80, 115, 251, 0.1); backdrop-filter: blur(8px);
            border-radius: 12px; padding: 40px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.05);
            border-left: 6px solid #5073fb;
            margin-top: 42px; display: flex;
            justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 20px;
        }

        .stat-card {
            background: white; padding: 20px 24px;
            border-radius: 10px;
            box-shadow: 0 6px 12px #5073fb;
            text-align: center; min-width: 120px;
        }

        .stat-card h3 {
        margin: 0;
        font-size: 24px;
        color: #5073fb;
        }

        .stat-card p {
        margin: 5px 0 0;
        font-size: 14px;
        color: #333;
        }

        .unit-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px; margin-top: 40px;
        }

        .unit-card {
            backdrop-filter: blur(8px);
            border-radius: 12px; padding: 30px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #5073fb;
            transition: transform 0.2s ease;
        }

        .unit-card:hover { transform: translateY(-4px); }

        .modal {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex; justify-content: center;
            align-items: center; z-index: 9999;
        }

        .modal-content {
            background: white; padding: 20px;
            border-radius: 10px; width: 400px;
            position: relative;
        }

        .modal-content .close {
            position: absolute; right: 15px;
            top: 10px; font-size: 20px;
            cursor: pointer;
        }

        .modal-content input[type="text"],
        .modal-content input[type="password"],
        .modal-content input[type="file"] {
            width: 100%; padding: 8px; margin-bottom: 12px;
        }

        .modal-content button {
            padding: 10px 20px; background-color: #5073fb;
            color: white; border: none;
            border-radius: 5px; cursor: pointer;
        }

    </style>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const pastelColors = [
            "rgba(255, 179, 186, 0.4)", "rgba(255, 223, 186, 0.4)",
            "rgba(255, 255, 186, 0.4)", "rgba(186, 255, 201, 0.4)",
            "rgba(186, 225, 255, 0.4)", "rgba(218, 186, 255, 0.4)"
        ];
        const unitCards = document.querySelectorAll('.unit-card');
        unitCards.forEach(card => {
            const color = pastelColors[Math.floor(Math.random() * pastelColors.length)];
            card.style.background = color;
        });
    });
    </script>

</head>


<body>
    <?php include 'resources\pages\student\include\topbar.php'; ?>

<section class="main">
<?php include 'resources\pages\student\include\sidebar.php'; ?>
<div class="main--content">
            <div class="welcome-card-grid">
                <div style="flex: 1;">
                    <h2>Hello, <?= htmlspecialchars($studentName); ?>!</h2>
                    <p>Welcome back! Hope you’re having a productive day.</p>
                </div>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div class="stat-card">
                        <h3><?= count($units) ?></h3>
                        <p>Registered Courses</p>
                    </div>
                    <div class="stat-card">
                        <h3><?= date('j M Y') ?></h3>
                        <p>Today’s Date</p>
                    </div>
                </div>
            </div>

            <?php if (count($units) > 0): ?>
                <h3 style="margin-top: 40px;">Your Registered Courses:</h3>
                <div class="unit-cards">
                    <?php foreach ($units as $unit): ?>
                        <div class="unit-card">
                            <h4><?= htmlspecialchars($unit['unitCode']) ?> - <?= htmlspecialchars($unit['unitName']) ?></h4>
                            <p><strong>Session:</strong> <?= htmlspecialchars($unit['session_name'] ?? '-') ?></p>
                            <p><strong>Registered:</strong> <?= htmlspecialchars($unit['date_registered']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="margin-top: 30px;">You have not registered for any courses yet.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Modal -->
<div id="studentProfileModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close" onclick="closeStudentProfileModal()">&times;</span>
        <h3>Update Profile</h3>
        <form id="studentUpdateProfileForm" enctype="multipart/form-data">
            <label>Email</label>
            <input type="text" name="email" value="<?= htmlspecialchars($student['email'] ?? '') ?>" disabled>

            <label>Phone No</label>
            <input type="text" name="phoneNo" required value="<?= htmlspecialchars($student['phoneNo'] ?? '') ?>">

            <label>Old Password</label>
            <input type="password" name="old_password" placeholder="Enter old password">

            <label>New Password</label>
            <input type="password" name="new_password" placeholder="Enter new password">

            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" placeholder="Confirm new password">

            <label>Profile Picture</label>
            <input type="file" name="profileImage" accept="image/*">

            <button type="submit">Update</button>
        </form>
    </div>
</div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const pastelColors = [
                "rgba(255, 179, 186, 0.4)", "rgba(255, 223, 186, 0.4)",
                "rgba(255, 255, 186, 0.4)", "rgba(186, 255, 201, 0.4)",
                "rgba(186, 225, 255, 0.4)", "rgba(218, 186, 255, 0.4)"
            ];
            const unitCards = document.querySelectorAll('.unit-card');
            unitCards.forEach(card => {
                const color = pastelColors[Math.floor(Math.random() * pastelColors.length)];
                card.style.background = color;
            });
        });
        
    </script>
</body>
</html>