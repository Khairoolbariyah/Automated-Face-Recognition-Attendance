<?php
require_once __DIR__ . "/../../../database/database_connection.php";

$courseId = $_GET['course_id'] ?? '';

if (!$courseId) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("SELECT unitCode, name FROM tblunit WHERE courseID = ?");
$stmt->execute([$courseId]);
$units = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($units);
