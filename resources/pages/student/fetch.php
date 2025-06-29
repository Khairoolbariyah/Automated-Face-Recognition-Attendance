<?php
require_once __DIR__ . "/../../../database/database_connection.php";

$course_id = $_GET['course_id'] ?? '';

if (!$course_id) {
    echo json_encode([]);
    exit();
}

// Fetch distinct unit codes and names registered under the course
$stmt = $pdo->prepare("
    SELECT DISTINCT unit_code AS unitCode, unit_name AS name
    FROM tblcourseregistration
    WHERE course_id = ?
");
$stmt->execute([$course_id]);
$units = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($units);
