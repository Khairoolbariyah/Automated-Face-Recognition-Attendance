<?php
session_start();
require_once '../../../database/database_connection.php';

header('Content-Type: application/json');

// Pastikan user login
if (!isset($_SESSION['user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Sesi tamat. Sila log masuk semula.']);
    exit;
}

$userId = $_SESSION['user']['id'];
$phoneNo = $_POST['phoneNo'] ?? '';
$password = $_POST['password'] ?? '';
$imageName = null;

try {
    // Handle gambar jika ada
    if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../../resources/uploads/profile/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $originalName = basename($_FILES['profileImage']['name']);
        $ext = pathinfo($originalName, PATHINFO_EXTENSION);
        $newName = 'lecturer_' . $userId . '_' . time() . '.' . $ext;
        $uploadPath = $uploadDir . $newName;

        if (move_uploaded_file($_FILES['profileImage']['tmp_name'], $uploadPath)) {
            $imageName = $newName;
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memuat naik gambar.']);
            exit;
        }
    }

    // Bina query kemaskini
    $query = "UPDATE tbllecture SET phoneNo = :phoneNo";
    $params = ['phoneNo' => $phoneNo];

    if (!empty($password)) {
        $query .= ", password = :password";
        $params['password'] = password_hash($password, PASSWORD_BCRYPT);
    }

    if ($imageName) {
        $query .= ", profileImage = :profileImage";
        $params['profileImage'] = $imageName;
    }

    $query .= " WHERE Id = :userId";
    $params['userId'] = $userId;

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);

    echo json_encode(['status' => 'success', 'message' => 'Profil berjaya dikemaskini.']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Ralat: ' . $e->getMessage()]);
}
