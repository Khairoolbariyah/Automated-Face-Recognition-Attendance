<?php

//handle user login logics 



$errors = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $userType = $_POST['user_type'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    }

    if (empty($password)) {
        $errors['password'] = 'Password cannot be empty';
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        exit();
    }
    if ($userType == "administrator") {
        $stmt = $pdo->prepare("SELECT * FROM tbladmin WHERE email = :email");
    } elseif ($userType == "lecture") {
        $stmt = $pdo->prepare("SELECT * FROM tbllecture WHERE email = :email");
    }elseif ($userType == "student") {
        $stmt = $pdo->prepare("SELECT * FROM tblstudents WHERE email  = :email");
    }
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

  
    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user'] = [
            'id' => $user['Id'],
            'email' => $user['email'],
            'name' => $user['firstName'],
            'role' => $userType,
        ];

        header('Location: home');
        exit();
    } else {
        $errors['login'] = 'Invalid email or password';
        $_SESSION['errors'] = $errors;
    }
}
if (isset($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
}


function display_error($error, $is_main = false)
{
    global $errors;
    if (isset($errors["{$error}"])) {

        echo '<div class="' . ($is_main ? 'error-main' : 'error') . '">
                  <p>' . $errors["{$error}"] . '</p>
           </div>';
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Login to access dashboard </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="resources/assets/css/login_styles.css">
</head>

<body>

    <div class="login-wrapper">
    <div class="glass-card">
        <div class="login-header">
            <img src="resources/images/logo/attnlg2.jpeg" alt="Logo" />
            <h1>Smart Attendance</h1>
            <p class="tagline">Secure Portal Login</p>
        </div>

        <?php display_error('login', true); ?>

        <form method="POST">
            <div class="input-group">
                <i class="fas fa-user-tag"></i>
                <select name="user_type" required>
                    <option value="">Select User</option>
                    <option value="student">Student</option>
                    <option value="lecture">Lecture</option>
                    <option value="administrator">Admin</option>
                </select>
            </div>

            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
                <?php display_error('email'); ?>
            </div>

            <div class="input-group password">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <i id="eye" class="fas fa-eye"></i>
                <?php display_error('password'); ?>
            </div>

            <div class="recover">
                <a href="index.php?request_site=auth/forgot_password">Forgot Password?</a>
            </div>

            <button type="submit" class="btn" name="login">Login</button>

            <p class="signup-link">
                Don't have an account? <a href="index.php?request_site=signup_select">Sign up here</a>
            </p>
        </form>
    </div>
</div>

    <script src="resources/assets/javascript/script.js"></script>
</body>

</html>