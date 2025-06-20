<?php
require_once 'database_connection.php';
$course_id = intval($_GET['course_id'] ?? 0);

$stmt = $pdo->prepare("SELECT unitCode, name FROM tblunit WHERE courseID = ?");
$stmt->execute([$course_id]);
$units = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($units);
