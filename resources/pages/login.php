<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle user login logic
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    // Validate and sanitize inputs
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $userType = $_POST['user_type'];

    // Input validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    }

    if (empty($password)) {
        $errors['password'] = 'Password cannot be empty';
    }

    if (empty($userType)) {
        $errors['user_type'] = 'Please select user type';
    }

    // If no errors, proceed with login
    if (empty($errors)) {
        try {
            // Determine which table to query based on user type
            $table = '';
            switch ($userType) {
                case 'administrator':
                    $table = 'tbladmin';
                    break;
                case 'lecture':
                    $table = 'tbllecture';
                    break;
                case 'student':
                    $table = 'tblstudents';
                    break;
                default:
                    $errors['login'] = 'Invalid user type selected';
                    break;
            }

            if (!empty($table)) {
                // Prepare and execute query
                $stmt = $pdo->prepare("SELECT * FROM $table WHERE emailAddress = :email LIMIT 1");
                $stmt->execute([':email' => $email]);
                $user = $stmt->fetch();

                // Verify user exists and password is correct
                if ($user && password_verify($password, $user['password'])) {
                    // Set session data
                    $_SESSION['user'] = [
                        'id' => $user['Id'],
                        'email' => $user['emailAddress'],
                        'name' => $user['firstName'],
                        'role' => $userType,
                    ];

                    // Redirect based on user type
                    $redirectUrl = 'index.php?request_site=home';
                    
                    // You can customize redirect URLs per user type if needed
                    /* 
                    switch ($userType) {
                        case 'administrator':
                            $redirectUrl = 'admin_dashboard.php';
                            break;
                        case 'lecture':
                            $redirectUrl = 'lecture_dashboard.php';
                            break;
                        case 'student':
                            $redirectUrl = 'student_dashboard.php';
                            break;
                    }
                    */
                    
                    header("Location: $redirectUrl");
                    exit();
                } else {
                    $errors['login'] = 'Invalid email or password';
                }
            }
        } catch (PDOException $e) {
            $errors['login'] = 'Database error: ' . $e->getMessage();
        }
    }

    // Store errors in session if any
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
    }
}

// Retrieve errors from session if they exist
if (isset($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
    unset($_SESSION['errors']); // Clear errors after displaying
}

function display_error($error, $is_main = false) {
    global $errors;
    if (isset($errors[$error])) {
        echo '<div class="' . ($is_main ? 'error-main' : 'error') . '">
                  <p>' . htmlspecialchars($errors[$error]) . '</p>
              </div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login to access dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="resources/assets/css/login_styles.css">
</head>

<body>
    <div class="container" id="signIn">
        <h2 class="system-title">SMART ATTENDANCE SYSTEM</h2>
        <h1 class="form-title">Sign In</h1>
        
        <?php display_error('login', true); ?>
        
        <form method="POST" action="">
            <div class="input-group">
                <i class="fas fa-user-tie"></i>
                <select name="user_type" required>
                    <option value="">Select User Type</option>
                    <option value="lecture" <?= isset($_POST['user_type']) && $_POST['user_type'] === 'lecture' ? 'selected' : '' ?>>Lecture</option>
                    <option value="administrator" <?= isset($_POST['user_type']) && $_POST['user_type'] === 'administrator' ? 'selected' : '' ?>>Admin</option>
                    <option value="student" <?= isset($_POST['user_type']) && $_POST['user_type'] === 'student' ? 'selected' : '' ?>>Student</option>
                </select>
                <?php display_error('user_type'); ?>
            </div>
            
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" id="email" placeholder="Email" 
                       value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
                <?php display_error('email'); ?>
            </div>
            
            <div class="input-group password">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <i id="eye" class="fa fa-eye"></i>
                <?php display_error('password'); ?>
            </div>
            
            <p class="recover">
                <a href="index.php?request_site=auth/forgot_password">Forgot Password?</a>
            </p>

            <input type="submit" class="btn" value="Sign In" name="login">
            
            <p class="signup-link">
                Don't have an account?
                <a href="index.php?request_site=signup_select">Sign up</a>
            </p>
        </form>
    </div>
    
    <script src="resources/assets/javascript/script.js"></script>
    <script>
        // Toggle password visibility
        document.getElementById('eye').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>