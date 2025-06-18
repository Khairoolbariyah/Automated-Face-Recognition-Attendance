<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "attendance_idpproject";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $session = $_POST['session_name'];
    $program_id = $_POST['program_id'];
    $course_code = $_POST['course_code'];
    $course_name = $_POST['course_name'];
    $lecture_title = $_POST['lecture_title'];
    $lecture_venue = $_POST['lecture_venue'];
    $lecture_date = $_POST['lecture_date'];

    $sql = "INSERT INTO tblcourseregistration (session_name, program_id, course_code, course_name, lecture_title, lecture_venue, lecture_date)
            VALUES ('$session', '$program_id', '$course_code', '$course_name', '$lecture_title', '$lecture_venue', '$lecture_date')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Course registration saved successfully');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="resources/images/logo/attnlg.png" rel="icon">
    <title>lecture Dashboard</title>
    <link rel="stylesheet" href="resources/assets/css/styles.css">
    <script defer src="resources/assets/javascript/face_logics/face-api.min.js"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css" rel="stylesheet">
    <title>Course Registration</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 20px; }
        .container { background: #fff; padding: 20px; max-width: 600px; margin: auto; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
<?php include 'includes/topbar.php'; ?>
    <section class="main">
        <?php include 'includes/sidebar.php'; ?>
<div class="container">
    <h2>Course Registration Form</h2>
    <form method="post" action="">
        <div class="form-group">
            <label for="session">Session</label>
            <select name="session_name" required>
                <option value="">-- Select Session --</option>
                <?php
                $currentYear = date('Y');
                $startYear = 2000;
                for ($year = $startYear; $year <= $currentYear; $year++) {
                    $nextYear = $year + 1;
                    $session = "$year/$nextYear";
                    echo "<option value=\"$session\">$session</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Program ID</label>
            <input type="text" name="program_id" required>
        </div>

        <div class="form-group">
            <label>Course Code</label>
            <input type="text" name="course_code" required>
        </div>

        <div class="form-group">
            <label>Course Name</label>
            <input type="text" name="course_name" required>
        </div>

        <div class="form-group">
            <label>Lecture Title</label>
            <input type="text" name="lecture_title" required>
        </div>

        <div class="form-group">
            <label>Lecture Venue</label>
            <input type="text" name="lecture_venue" required>
        </div>

        <div class="form-group">
            <label>Lecture Date</label>
            <input type="date" name="lecture_date" required>
        </div>

        <button type="submit">Save Registration</button>
    </form>
</div>

</body>
</html>