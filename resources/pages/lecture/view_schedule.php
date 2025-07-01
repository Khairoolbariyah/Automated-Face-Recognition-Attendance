<?php
require_once __DIR__ . "/../../../database/database_connection.php";
require_once __DIR__ . "/../../../resources/lib/php_functions.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$loggedInUser = $_SESSION['user'] ?? null;
if (!$loggedInUser || $loggedInUser['role'] !== 'lecture') {
    echo "<script>alert('Access denied. Only lecturers can view this page.'); window.location.href = 'home';</script>";
    exit();
}

$lecturerId = $loggedInUser['id'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lecturer Schedule</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="../../images/logo/attnlg.png" rel="icon">
    <link rel="stylesheet" href="resources/assets/css/admin_styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <style>
        #calendar { background: #fff; padding: 20px; margin: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .fc-day-today { background-color: #cce5ff !important; border-top: 2px solid #007bff; }
        .fc-button, .fc-button-primary { background: #007bff; border: none; }
        .fc-button:hover { background: #0056b3 !important; }
        .fc-button:disabled { background: #a0cfff !important; }
    </style>
</head>
<body>
<?php include __DIR__. "/includes/topbar.php"; ?>
<section class="main">
<?php include __DIR__. "/includes/sidebar.php"; ?>
    <div class="main--content">
        <div id="calendar"></div>
    </div>
</section>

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
            $dayMap = [
                "Sunday" => 0, "Monday" => 1, "Tuesday" => 2,
                "Wednesday" => 3, "Thursday" => 4,
                "Friday" => 5, "Saturday" => 6
            ];
            $colors = ["#dc3545", "#6f42c1", "#28a745", "#ffc107", "#17a2b8", "#007bff"];
            $unitColors = [];
            $colorIndex = 0;

            $sql = "SELECT s.*, l.firstName, l.lastName, u.name AS unitName, v.className AS venueName FROM tblschedule s 
                    JOIN tbllecture l ON s.lecturerId = l.Id 
                    JOIN tblunit u ON s.unitCode = u.unitCode
                    JOIN tblvenue v ON s.venueId = v.Id
                    WHERE s.lecturerId = :lecturerId";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['lecturerId' => $lecturerId]);
            $scheduleData = $stmt->fetchAll();

            foreach ($scheduleData as $row) {//add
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
        ],
        eventClick: function(info) {
            const eventId = info.event.id;
            const confirmDelete = confirm("Do you want to delete this schedule?");
            if (confirmDelete) {
                fetch('resources/pages/lecture/delete_schedule.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `id=${eventId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        info.event.remove();
                        alert("Schedule deleted successfully.");
                    } else {
                        alert("Failed to delete schedule.");
                    }
                })
                .catch(() => alert("Error communicating with server."));
            }
        }
    });
    calendar.render();
});
</script>
</body>
</html> 