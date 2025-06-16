<?php
require_once __DIR__ . '/../../../database/database_connection.php';
require_once __DIR__ . '/../../../resources/lib/php_functions.php';
require_once __DIR__ . '/../../../vendor/autoload.php'; 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../../../vendor/autoload.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
   

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format.';
    }


    if (empty($errors)) {
        $roles = ['administrator' => ['table' => 'tbladmin', 'column' => 'emailAddress'],
    'lecture' => ['table' => 'tbllecture', 'column' => 'emailAddress'],
    'student' => ['table' => 'tblstudents', 'column' => 'email'],
        ];

        $user = null;
        $foundRole = null;

        foreach ($roles as $role => $info) {
            $stmt = $pdo->prepare("SELECT * FROM {$info['table']} WHERE {$info['column']} = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

    if ($user) {
        $foundRole = $role;
        break;
    }
}


        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', time() + 3600);

            $pdo->prepare("INSERT INTO password_resets (email, token, expires_at, role) VALUES (?, ?, ?, ?)")
                ->execute([$email, $token, $expires, $foundRole]);

            $resetLink = "http://localhost/index.php?request_site=reset_password&token=$token";

// Load Composer's autoloader

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'youremail@gmail.com'; // Your Gmail
    $mail->Password   = 'your-app-password';   // Your Gmail App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Recipients
    $mail->setFrom('youremail@gmail.com', 'Smart Attendance System');
    $mail->addAddress($email);

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Password Reset Request';
    $mail->Body    = "
        <p>Hi,</p>
        <p>You requested a password reset. Click the link below to reset your password:</p>
        <p><a href='$resetLink'>$resetLink</a></p>
        <p>If you didn't request this, you can ignore this email.</p>
    ";

    $mail->send();
    $success = "A password reset link has been sent to your email.";
} catch (Exception $e) {
    $errors['email'] = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

        } else {
            $errors['email'] = 'No user found with that email.';
        }
    }
}

function display_error($key) {
    global $errors;
    if (isset($errors[$key])) {
        echo '<div class="error"><p>' . $errors[$key] . '</p></div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/Face-Recognition-Attendance-System-main/resources/assets/css/login_styles.css">
</head>
<body>

<div class="container" id="signIn">
    <h2 class="system-title">SMART ATTENDANCE SYSTEM</h2>
    <h1 class="form-title">Forgot Password</h1>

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
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required>
            <?php display_error('email'); ?>
        </div>

        <input type="submit" class="btn" value="Send Reset Link">

        <p class="signup-link">
            Back to login? <a href="index.php?request_site=login">Click here</a>
        </p>
    </form>
</div>
        <script src="resources/assets/javascript/script.js"></script>
</body>
</html>
