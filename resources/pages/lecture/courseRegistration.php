<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "attendance-db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch lecturer and venue options
$lecturerOptions = '';
$result = $conn->query("SELECT Id, firstName, lastName FROM tbllecture");
while ($row = $result->fetch_assoc()) {
    $lecturerOptions .= "<option value='{$row["firstName"]} {$row["lastName"]}'>{$row["firstName"]} {$row["lastName"]}</option>";
}

$venueOptions = '';
$result = $conn->query("SELECT className FROM tblvenue");
while ($row = $result->fetch_assoc()) {
    $venueOptions .= "<option value='{$row["className"]}'>{$row["className"]}</option>";
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $session = $_POST['session_name'];
    $program_id = $_POST['course_id'];
    $course_code = $_POST['unit_code'];
    $course_name = $_POST['unit_name'];

    if (!empty($_POST['lecture_title'])) {
        $titles = $_POST['lecture_title'];
        $lecturers = $_POST['lecturer_name'];
        $venues = $_POST['lecture_venue'];
       // $s_venues = $_POST['specific_venue'];
        $dates = $_POST['lecture_date'];
        $startTimes = $_POST['start_time'];
        $endTimes = $_POST['end_time'];

        $stmt = $conn->prepare("INSERT INTO tblcourseregistration 
<<<<<<< HEAD
            (session_name, course_id, unit_code, unit_name, lecture_title, lecturer_name, lecture_venue, lecture_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        if ($stmt) {
            $stmt->bind_param("ssssssss", $session, $program_id, $course_code, $course_name, $title, $lecturer, $venue, $date);
=======
            (session_name, course_id, unit_code, unit_name, lecture_title, lecturer_name, lecture_venue, specific_venue, lecture_date, start_time, end_time) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if ($stmt) {
            $stmt->bind_param("sssssssssss", $session, $program_id, $course_code, $course_name, $title, $lecturer, $venue, $specificVenue, $date, $startTime, $endTime);
>>>>>>> e760757d967a5b2d44f5d2209591eeff6b6ae8bc

            $success = true;
            foreach ($titles as $i => $title) {
                $lecturer = $lecturers[$i];
                $venue = $venues[$i];
<<<<<<< HEAD
                //$specificVenue = $s_venues[$i];
                //$date = $dates[$i];
                $date = date("Y-m-d H:i:s", strtotime($dates[$i]));
=======
                $specificVenue = $s_venues[$i];
                $date = $dates[$i];
                $startTime = $startTimes[$i];
                $endTime = $endTimes[$i];

>>>>>>> e760757d967a5b2d44f5d2209591eeff6b6ae8bc
                if (!$stmt->execute()) {
                    $success = false;
                    break;
                }
            }
            $stmt->close(); 

            // Insert unit into tblunit if not exists
            $checkUnit = $conn->prepare("SELECT * FROM tblunit WHERE unitCode = ?");
            $checkUnit->bind_param("s", $course_code);
            $checkUnit->execute();
            $result = $checkUnit->get_result();

            if ($result->num_rows === 0) {
                $insertUnit = $conn->prepare("INSERT INTO tblunit (name, unitCode, courseID, dateCreated) VALUES (?, ?, ?, ?)");
                $today = date("Y-m-d");
                $insertUnit->bind_param("ssis", $course_name, $course_code, $program_id, $today);
                $insertUnit->execute();
                $insertUnit->close();
            }
            echo "<script>alert('" . ($success ? "Registration successful" : "Registration failed") . "');</script>";
        }
    } else {
        echo "<script>alert('Please add at least one lecture.');</script>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Course Registration</title>
    <link rel="stylesheet" href="resources/assets/css/styles.css">
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 20px; }
        .container { background: #fff; padding: 20px; max-width: 600px; margin: auto; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        hr { margin: 20px 0; }
    </style>
</head>
<body>

<?php include 'includes/topbar.php'; ?>
<section class="main">
<?php include 'includes/sidebar.php'; ?>

<div class="container">
    <h2>Course Registration</h2>
    <form method="post">
        <!-- Static Fields -->
        <div class="form-group">
            <label>Session</label>
            <select name="session_name" required>
                <option value="">Select Session</option>
                <?php
                for ($year = 2025; $year <= 2035; $year++) {
                    $next = $year + 1;
                    echo "<option value='$year/$next Sem 1'>$year/$next Sem 1</option>";
                    echo "<option value='$year/$next Sem 2'>$year/$next Sem 2</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group"><label>Course ID</label></div>
        <select name="course_id" required>
            <option value="">Select Course</option>
            <?php
            $result = $conn->query("SELECT Id, name FROM tblcourse");
            while ($row = $result->fetch_assoc()) {
                echo "<option value='{$row["Id"]}'>{$row["name"]}</option>";
            }
            ?>
        </select>

<<<<<<< HEAD
        <div class="form-group"><label>Unit Code</label>
            <input type="text" name="unit_code" placeholder="Unit Code">
        </div>

        <div class="form-group"><label>Unit Name</label>
            <input type="text" name="unit_name" placeholder="Unit Name">
=======
        <div class="form-group">
            <label>Unit Code</label>
            <select name="unit_code" required>
                <option value="">Select Unit Code</option>
                <?php
                $result = $conn->query("SELECT unitCode, name FROM tblunit");
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='{$row["unitCode"]}'>{$row["unitCode"]} - {$row["name"]}</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Unit Name</label>
            <select name="unit_name" required>
                <option value="">Select Unit Name</option>
                <?php
                $result = $conn->query("SELECT name FROM tblunit");
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='{$row["name"]}'>{$row["name"]}</option>";
                }
                ?>
            </select>
>>>>>>> e760757d967a5b2d44f5d2209591eeff6b6ae8bc
        </div>

        <!-- Dynamic Lecture Section -->
        <div id="lecture-section">
            <h3>Lecture Details</h3>
            <button type="button" onclick="addLecture()">Add Lecture</button>
        </div>

        <br><button type="submit">Save Registration</button>
    </form>
</div>

<script>
function addLecture() {
    const container = document.createElement("div");
    container.classList.add("lecture-entry");

    container.innerHTML = `
        <div class="form-group">
            <label>Lecture Title</label>
            <input type="text" name="lecture_title[]" required>
        </div>
        <div class="form-group">
            <label>Lecturer Name</label>
            <select name="lecturer_name[]" required>
                <option value="">Select Lecturer</option>
                <?= $lecturerOptions ?>
            </select>
        </div>
        <div class="form-group">
            <label>Lecture Venue</label>
            <select name="lecture_venue[]" required>
                <option value="">Select Venue</option>
                <?= $venueOptions ?>
            </select>
        </div>
<<<<<<< HEAD
=======
        <div class="form-group">
            <label>Specific Venue</label>
            <input type="text" name="specific_venue[]" required>
        </div>
>>>>>>> e760757d967a5b2d44f5d2209591eeff6b6ae8bc
        <div class="form-group">
            <label>Lecture Date</label>
            <input type="datetime-local" name="lecture_date[]" required>
        </div>
        <div class="form-group">
            <label>Start Time</label>
            <input type="time" name="start_time[]" required>
        </div>
        <div class="form-group">
            <label>End Time</label>
            <input type="time" name="end_time[]" required>
        </div>
        <button type="button" onclick="this.parentElement.remove()">Remove</button>
        <hr>
    `;
    document.getElementById("lecture-section").appendChild(container);
}
</script>

</body>
</html>
