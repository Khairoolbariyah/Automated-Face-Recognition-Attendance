<?php
require_once __DIR__ . "/../../../database/database_connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventId = $_POST['id'] ?? null;

    if ($eventId) {
        $stmt = $pdo->prepare("DELETE FROM tblschedule WHERE Id = ?");
        $success = $stmt->execute([$eventId]);

        echo json_encode(['success' => $success]);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
