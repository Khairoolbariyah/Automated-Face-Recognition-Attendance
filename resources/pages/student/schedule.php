<?php
require_once __DIR__ . "/../../../database/database_connection.php";
require_once __DIR__ . "/../../../resources/lib/php_functions.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$loggedInUser = $_SESSION['user'] ?? null;
if (!$loggedInUser || $loggedInUser['role'] !== 'student') {
    echo "<script>alert('Access denied. Only students can view this page.'); window.location.href = 'home';</script>";
    exit();
}

$studentId = $loggedInUser['id'];
$studentName = $loggedInUser['name'] ?? "Student";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Schedule</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="resources/images/logo/attnlg.png" rel="icon">
    <link href="../../images/logo/attnlg.png" rel="icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css">
    <link rel="stylesheet" href="resources\assets\css\styles.css">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <style>
       
        #calendar {
            background: #fff;
            padding-top: 60px;
            padding-left: 0px;
            margin: 0px auto;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            max-width: 900px;
        }
        .fc-day-today {
            background-color: #cce5ff !important;
            border-top: 2px solid #007bff;
        }
        .fc-button, .fc-button-primary {
            background: #007bff;
            border: none;
        }
        .fc-button:hover {
            background: #0056b3 !important;
        }
        .fc-button:disabled {
            background: #a0cfff !important;
        }
    </style>
</head>
<body>
    <?php include 'resources\pages\student\include\topbar.php'; ?>
    <?php include 'resources\pages\student\include\sidebar.php'; ?>
    <div id="calendar"></div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridWeek',
            allDaySlot: false,
            slotMinTime: '07:00:00',
            slotMaxTime: '22:00:00',
            height: 'auto',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: ''
            },
            events: [
                <?php
                $colors = ["#dc3545", "#6f42c1", "#28a745", "#ffc107", "#17a2b8", "#007bff"];
                $unitColors = [];
                $colorIndex = 0;

                $sql = "
                    SELECT s.*, l.firstName, l.lastName, u.name AS unitName, v.className AS venueName 
                    FROM student_units su
                    JOIN tblunit u ON su.unit_code = u.unitCode
                    JOIN tblschedule s ON s.unitCode = u.unitCode
                    JOIN tbllecture l ON s.lecturerId = l.Id 
                    JOIN tblvenue v ON s.venueId = v.Id
                    WHERE su.student_id = :studentId
                ";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['studentId' => $studentId]);
                $scheduleData = $stmt->fetchAll();

                foreach ($scheduleData as $row) {
                    $unitCode = $row['unitCode'];
                    if (!isset($unitColors[$unitCode])) {
                        $unitColors[$unitCode] = $colors[$colorIndex % count($colors)];
                        $colorIndex++;
                    }
                    $eventColor = $unitColors[$unitCode];

                    $title = $unitCode . " - " . $row['unitName'] . " (" . $row['firstName'] . " " . $row['lastName'] . ") @ " . $row['venueName'];
                    $start = $row['date'] . 'T' . $row['startTime'];
                    $end = $row['date'] . 'T' . $row['endTime'];

                    echo "{\n" .
                        "  id: '" . $row["Id"] . "',\n" .
                        "  title: '" . addslashes($title) . "',\n" .
                        "  start: '" . $start . "',\n" .
                        "  end: '" . $end . "',\n" .
                        "  backgroundColor: '" . $eventColor . "',\n" .
                        "  borderColor: '" . $eventColor . "',\n" .
                        "  display: 'block'\n" .
                    "},\n";
                }
                ?>
            ]
        });
        calendar.render();
    });
    </script>
</body>
</html>
