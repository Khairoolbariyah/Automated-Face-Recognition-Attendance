<?php
session_start();
require_once __DIR__ . '/../../../database/database_connection.php';

if (!isset($_SESSION['user']['id']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: /IDP-AUTOMATED-ATTENDANCE/index.php?request_site=login");
    exit();
}

$student_id = $_SESSION['user']['id'];
$unit_ids = $_POST['unit_ids'] ?? [];
$course_id = $_POST['course_id'] ?? null;

if (empty($unit_ids) || !$course_id) {
    header("Location: /IDP-AUTOMATED-ATTENDANCE/index.php?request_site=registration&status=error&message=" . urlencode("No units selected or course ID missing."));
    exit();
}

try {
    $pdo->beginTransaction();

    // Get unit codes for selected unit IDs
    $placeholders = implode(',', array_fill(0, count($unit_ids), '?'));
    $unitQuery = $pdo->prepare("SELECT unitCode FROM tblunit WHERE Id IN ($placeholders)");
    $unitQuery->execute($unit_ids);
    $unitCodes = $unitQuery->fetchAll(PDO::FETCH_COLUMN);

    // Get already registered unit codes for the student
    $existingQuery = $pdo->prepare("SELECT unit_code FROM student_units WHERE student_id = ?");
    $existingQuery->execute([$student_id]);
    $existingUnits = $existingQuery->fetchAll(PDO::FETCH_COLUMN);

    // Insert only new unit registrations
    $insertStmt = $pdo->prepare("INSERT INTO student_units (student_id, unit_code) VALUES (?, ?)");
    foreach ($unitCodes as $code) {
        if (!in_array($code, $existingUnits)) {
            $insertStmt->execute([$student_id, $code]);
        }
    }

    $pdo->commit();

    header("Location: /IDP-AUTOMATED-ATTENDANCE/index.php?request_site=registration&status=success");
    exit();

} catch (Exception $e) {
    $pdo->rollBack();
    $error = urlencode("Registration failed: " . $e->getMessage());
    header("Location: /IDP-AUTOMATED-ATTENDANCE/index.php?request_site=registration&status=error&message=$error");
    exit();
}