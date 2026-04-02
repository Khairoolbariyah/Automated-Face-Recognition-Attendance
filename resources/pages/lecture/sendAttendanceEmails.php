<?php
require_once __DIR__ . '/../../../database/database_connection.php';
require_once __DIR__ . '/../../../vendor/autoload.php';
require_once(__DIR__ . '/../../lib/php_functions.php');

header('Content-Type: application/json');

try {
    $today = date('Y-m-d');

    // Get today's attendance records
    $stmt = $pdo->prepare("SELECT studentRegistrationNumber, unit, attendanceStatus, dateMarked FROM tblattendance WHERE dateMarked = ?");
    $stmt->execute([$today]);
    $records = $stmt->fetchAll();

    if (!$records) {
        echo json_encode(['message' => 'No attendance records found for today.']);
        exit;
    }

    $successCount = 0;
    foreach ($records as $record) {
        $sent = sendAttendanceNotification(
            $record['studentRegistrationNumber'],
            $record['attendanceStatus'],
            $record['unit'],
            $record['dateMarked']
        );

        if ($sent) $successCount++;
    }

    echo json_encode(['message' => "$successCount email(s) sent successfully."]);
} catch (Exception $e) {
    echo json_encode(['message' => "Error: " . $e->getMessage()]);
}
