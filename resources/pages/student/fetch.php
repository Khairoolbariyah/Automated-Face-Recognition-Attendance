
<?php
require_once __DIR__ . "/../../../database/database_connection.php";

$courseId = $_GET['course_id'] ?? '';

if (!$courseId) {
    echo json_encode([]);
    exit;
}

//$stmt = $pdo->prepare("SELECT DISTINCT unit_code, unit_name FROM tblcourseregistration WHERE course_id = ?");
$stmt = $pdo->prepare("SELECT DISTINCT unitCode as unit_code, name as unit_name FROM tblunit WHERE courseID = ?");

$stmt->execute([$courseId]);
$units = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($units);
