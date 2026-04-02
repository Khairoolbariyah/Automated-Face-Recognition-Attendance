<?php
session_start();
require_once '../../../database/database_connection.php';
header('Content-Type: application/json');

// Check session
if (!isset($_SESSION['user'])) {
    echo json_encode(['status' => 'error', 'message' => 'Session expired. Please login again.']);
    exit;
}

$userId = $_SESSION['user']['id'];
$phoneNo = $_POST['phoneNo'] ?? '';
$oldPassword = $_POST['old_password'] ?? '';
$newPassword = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

// Validate phone number
if (empty($phoneNo)) {
    echo json_encode(['status' => 'error', 'message' => 'Phone number is required.']);
    exit;
}

try {
    $pdo->beginTransaction();

    // Password check
    if (!empty($newPassword)) {
        if ($newPassword !== $confirmPassword) {
            echo json_encode(['status' => 'error', 'message' => 'New password and confirmation do not match.']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT password FROM tblstudents WHERE Id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($oldPassword, $user['password'])) {
            echo json_encode(['status' => 'error', 'message' => 'Incorrect old password.']);
            exit;
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
    }

    // Handle profile image upload
    $profileImageName = null;
    if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/IDP-AUTOMATED-ATTENDANCE/resources/uploads/profile/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = pathinfo($_FILES['profileImage']['name'], PATHINFO_EXTENSION);
        $newFilename = uniqid('profile_', true) . '.' . $extension;
        $destination = $uploadDir . $newFilename;

        if (move_uploaded_file($_FILES['profileImage']['tmp_name'], $destination)) {
            $profileImageName = $newFilename;
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to upload image.']);
            exit;
        }
    }

    // Prepare update query
    $query = "UPDATE tblstudents SET phoneNo = :phoneNo";
    $params = ['phoneNo' => $phoneNo];

    if (!empty($newPassword)) {
        $query .= ", password = :password";
        $params['password'] = $hashedPassword;
    }

    if ($profileImageName) {
        $query .= ", profileImage = :profileImage";
        $params['profileImage'] = $profileImageName;
    }

    $query .= " WHERE Id = :userId";
    $params['userId'] = $userId;

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $pdo->commit();

    echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully.']);
} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
