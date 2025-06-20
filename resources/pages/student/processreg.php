<?php
session_start();
require_once 'database_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$unit_codes = $_POST['unit_codes'] ?? [];

if (!$unit_codes) {
    header("Location: index.php?page=registration&status=error&message=" . urlencode("No units selected."));
    exit();
}

try {
    $pdo->beginTransaction();

    $pdo->prepare("DELETE FROM student_units WHERE student_id = ?")
        ->execute([$student_id]);

    $stmt = $pdo->prepare("INSERT INTO student_units (student_id, unit_code) VALUES (?, ?)");
    foreach ($unit_codes as $code) {
        $stmt->execute([$student_id, $code]);
    }

    $pdo->commit();
    header("Location: index.php?page=registration&status=success");
} catch (Exception $e) {
    $pdo->rollBack();
    header("Location: index.php?page=registration&status=error&message=" . urlencode("Registration failed: " . $e->getMessage()));
}
