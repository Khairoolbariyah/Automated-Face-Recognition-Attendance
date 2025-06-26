<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../../database/database_connection.php";

// ✅ Corrected session ID access
$student_id = $_SESSION['user']['id'] ?? null;

if (!$student_id) {
    header("Location: login.php");
    exit();
}

// Get selected unit codes from form
$unit_codes = $_POST['unit_codes'] ?? [];

if (empty($unit_codes)) {
    header("Location: index.php?page=registration&status=error&message=" . urlencode("No units selected."));
    exit();
}

try {
    // Begin transaction
    $pdo->beginTransaction();

    // Remove previous unit registrations
    $pdo->prepare("DELETE FROM student_units WHERE student_id = ?")->execute([$student_id]);

    // Insert new selected units
    $stmt = $pdo->prepare("INSERT INTO student_units (student_id, unit_code) VALUES (?, ?)");
    foreach ($unit_codes as $code) {
        $stmt->execute([$student_id, $code]);
    }

    // Commit changes
    $pdo->commit();
    header("Location: index.php?page=registration&status=success");
    exit();
} catch (Exception $e) {
    $pdo->rollBack();
    header("Location: index.php?page=registration&status=error&message=" . urlencode("Registration failed: " . $e->getMessage()));
    exit();
}
