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
        $roles = ['administrator' => ['table' => 'tbladmin', 'column' => 'email'],
    'lecture' => ['table' => 'tbllecture', 'column' => 'email'],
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

<!-- Keep your PHP logic as-is -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password - Smart Attendance System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            max-width: 420px;
            width: 100%;
        }

        .system-title {
            text-align: center;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #0f172a;
        }

        .form-title {
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 25px;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group i {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #888;
        }

        .input-group input {
            width: 100%;
            padding: 12px 12px 12px 40px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            background: #f9fafb;
        }

        .input-group input:focus {
            border-color: #2563eb;
            background: #fff;
            outline: none;
        }

        .btn {
            width: 100%;
            background-color: #1d4ed8;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #1e3a8a;
        }

        .signup-link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
        }

        .signup-link a {
            color: #1d4ed8;
            text-decoration: none;
            font-weight: bold;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        .error-main {
            background-color: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .success-main {
            background-color: #d1fae5;
            border: 1px solid #10b981;
            color: #065f46;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .error p, .success p {
            margin: 0;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="system-title">SMART ATTENDANCE SYSTEM</h2>
    <h1 class="form-title">Forgot Password</h1>

    <?php if (!empty($errors)): ?>
        <div class="error-main">
            <?php foreach ($errors as $e): ?>
                <p><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="success-main">
            <p><?= htmlspecialchars($success) ?></p>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Enter your email address" required>
        </div>

        <input type="submit" class="btn" value="Send Reset Link">

        <p class="signup-link">
            Back to login? <a href="index.php?request_site=login">Click here</a>
        </p>
    </form>
</div>

</body>
</html>
