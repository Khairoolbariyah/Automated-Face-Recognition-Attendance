<?php
require_once __DIR__ . "/../../../database/database_connection.php";
require_once __DIR__ . "/../../../resources/lib/php_functions.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Add schedule
if (isset($_POST["addSchedule"])) {
    $unitCode = htmlspecialchars(trim($_POST["unitCode"]));
    $venueId = intval($_POST["venueId"]);
    $dayOfWeek = htmlspecialchars(trim($_POST["dayOfWeek"]));
    $startTime = $_POST["startTime"];
    $endTime = $_POST["endTime"];
    $lecturerId = intval($_POST["lecturerId"]);

    if ($unitCode && $venueId && $dayOfWeek && $startTime && $endTime && $lecturerId) {
        try {
            $query = $pdo->prepare("INSERT INTO tblschedule (unitCode, venueId, dayOfWeek, startTime, endTime, lecturerId) VALUES (:unitCode, :venueId, :dayOfWeek, :startTime, :endTime, :lecturerId)");
            $query->execute([
                ':unitCode' => $unitCode,
                ':venueId' => $venueId,
                ':dayOfWeek' => $dayOfWeek,
                ':startTime' => $startTime,
                ':endTime' => $endTime,
                ':lecturerId' => $lecturerId
            ]);
            $_SESSION['message'] = "Schedule Added Successfully";
            header("Location: ?request_site=manage_schedule");
            exit();
        } catch (PDOException $e) {
            $_SESSION['message'] = "Error: " . $e->getMessage();
        }
    } else {
        $_SESSION['message'] = "Please fill all fields.";
    }
}

// Delete schedule
if (isset($_POST['deleteSchedule'])) {
    $scheduleId = intval($_POST['scheduleId']);
    try {
        $pdo->prepare("DELETE FROM tblschedule WHERE Id = :id")->execute([':id' => $scheduleId]);
        $_SESSION['message'] = "Schedule Deleted Successfully";
        header("Location: ?request_site=manage_schedule");
        exit();
    } catch (PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>AMS - Schedule</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="../../images/logo/attnlg.png" rel="icon">
    <link rel="stylesheet" href="resources/assets/css/admin_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
<?php include __DIR__ . "/includes/topbar.php"; ?>
<section class="main">
    <?php include __DIR__ . "/includes/sidebar.php"; ?>
    <div class="main--content">
        <div id="overlay"></div>
        <?php showMessage(); ?>
        <div class="table-container">
            <div class="title" id="showButton">
                <h2 class="section--title">Weekly Schedule (Calendar View)</h2>
                <button class="add"><i class="ri-add-line"></i>Add Schedule</button>
            </div>
            <div id="calendar"></div>
        </div>

        <div class="formDiv--" id="form" style="display:none;">
        <form method="POST" action="?request_site=view_schedule" name="addSchedule">
                <div style="display:flex; justify-content:space-between;">
                    <div class="form-title"><p>Add Schedule</p></div>
                    <div><span class="close">&times;</span></div>
                </div>
                <select name="unitCode" required>
                    <option value="">Select Unit</option>
                    <?php
                    $units = fetch("SELECT unitCode, name FROM tblunit");
                    foreach ($units as $unit) {
                        echo "<option value='{$unit["unitCode"]}'>{$unit["unitCode"]} - {$unit["name"]}</option>";
                    }
                    ?>
                </select>
                <select name="lecturerId" required>
                    <option value="">Select Lecturer</option>
                    <?php
                    $lecturers = fetch("SELECT Id, firstName, lastName FROM tbllecture");
                    foreach ($lecturers as $lec) {
                        echo "<option value='{$lec["Id"]}'>{$lec["firstName"]} {$lec["lastName"]}</option>";
                    }
                    ?>
                </select>
                <select name="venueId" required>
                    <option value="">Select Venue</option>
                    <?php
                    $venues = fetch("SELECT Id, className FROM tblvenue");
                    foreach ($venues as $v) {
                        echo "<option value='{$v["Id"]}'>{$v["className"]}</option>";
                    }
                    ?>
                </select>
                <select name="dayOfWeek" required>
                    <option value="">Select Day</option>
                    <option value="Monday">Monday</option>
                    <option value="Tuesday">Tuesday</option>
                    <option value="Wednesday">Wednesday</option>
                    <option value="Thursday">Thursday</option>
                    <option value="Friday">Friday</option>
                    <option value="Saturday">Saturday</option>
                    <option value="Sunday">Sunday</option>
                </select>
                <input type="time" name="startTime" required>
                <input type="time" name="endTime" required>
                <input type="submit" name="addSchedule" value="Save Schedule" class="submit">
            </form>
        </div>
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
                    JOIN tblvenue v ON s.venueId = v.Id";
            $scheduleData = fetch($sql);
            foreach ($scheduleData as $row) {
                $unitCode = $row['unitCode'];
                if (!isset($unitColors[$unitCode])) {
                    $unitColors[$unitCode] = $colors[$colorIndex % count($colors)];
                    $colorIndex++;
                }
                $eventColor = $unitColors[$unitCode];

                $title = $unitCode . " - " . $row['unitName'] . " (" . $row['firstName'] . " " . $row['lastName'] . "){$row['venueName']}";
                $day = ucfirst(strtolower(trim($row['dayOfWeek'])));
                $dayIndex = $dayMap[$day] ?? null;
                if ($dayIndex !== null) {
                    echo "{
                        id: '{$row["Id"]}',
                        title: \"" . addslashes($title) . "\",
                        daysOfWeek: [\"$dayIndex\"],
                        startTime: \"{$row['startTime']}\",
                        endTime: \"{$row['endTime']}\",
                        backgroundColor: '$eventColor',
                        borderColor: '$eventColor',
                        display: 'block'
                    },";
                }
            }
            ?>
        ],
        eventClick: function(info) {
            if (confirm("Delete this schedule?")) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '?request_site=manage_schedule';
                form.innerHTML = `<input type="hidden" name="scheduleId" value="${info.event.id}">
                                  <input type="hidden" name="deleteSchedule" value="1">`;
                document.body.appendChild(form);
                form.submit();
            }
        }
    });
    calendar.render();
});
</script>

<?php js_asset(["admin_functions", "active_link", "script"]); ?>
</body>
</html>
