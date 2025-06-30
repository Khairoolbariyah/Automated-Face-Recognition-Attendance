<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "attendance-db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$venue = $_POST['venue'];
$date = $_POST['date'];
$start = $_POST['start'];
$end = $_POST['end'];

$stmt = $conn->prepare("
    SELECT * FROM tblcourseregistration 
    WHERE lecture_venue = ? 
      AND lecture_date = ?
      AND (
        (start_time < ? AND end_time > ?) OR
        (start_time < ? AND end_time > ?) OR
        (start_time >= ? AND end_time <= ?)
    )
");
$stmt->bind_param("ssssssss", $venue, $date, $end, $end, $start, $start, $start, $end);
$stmt->execute();
$result = $stmt->get_result();

echo ($result->num_rows > 0) ? "conflict" : "ok";
