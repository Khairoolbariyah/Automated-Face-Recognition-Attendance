<?php
require_once __DIR__ . '/../../../database/database_connection.php';
require_once __DIR__ . '/../../../resources/lib/php_functions.php';

$errors = [];
$success = '';
$token = $_GET['token'] ?? '';

if (!$token) {
    $errors['token'] = "Invalid or missing token.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW()");
        $stmt->execute([$token]);
        $reset = $stmt->fetch();

        if ($reset) {
            $email = $reset['email'];
            $role = $reset['role'];

            $table = $role === 'administrator' ? 'tbladmin' :
                     ($role === 'lecture' ? 'tbllecture' : 'tblstudents');

            $emailColumn = $role === 'student' ? 'email' : 'emailAddress';
            $passwordColumn = 'password';

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $updateStmt = $pdo->prepare("UPDATE $table SET $passwordColumn = :password WHERE $emailColumn = :email");
            $updateStmt->execute([
                'password' => $hashedPassword,
                'email' => $email
            ]);

            // Delete used token
            $pdo->prepare("DELETE FROM password_resets WHERE token = ?")->execute([$token]);

            $success = "Your password has been reset successfully. <a href='index.php?request_site=login'>Login here</a>";
        } else {
            $errors['token'] = "Invalid or expired token.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/Face-Recognition-Attendance-System-main/resources/assets/css/login_styles.css">
</head>
<body>
<div class="container" id="signIn">
    <h2 class="system-title">SMART ATTENDANCE SYSTEM</h2>
    <h1 class="form-title">Reset Password</h1>

    <?php if (!empty($errors)): ?>
        <div class="error-main">
            <?php foreach ($errors as $e): ?>
                <p><?= $e ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="error-main" style="background-color: green;">
            <p><?= $success ?></p>
        </div>
    <?php else: ?>
        <form method="POST">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="New Password" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            </div>

            <input type="submit" class="btn" value="Reset Password">

            <p class="signup-link">
                Back to login? <a href="index.php?request_site=login">Click here</a>
            </p>
        </form>
    <?php endif; ?>
</div>
<script src="resources/assets/javascript/script.js"></script>
</body>
</html>
