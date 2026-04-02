<?php
//require_once "includes/db_connection.php"; // Your PDO connection
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = htmlspecialchars(trim($_POST['lecturerId']));
    $first = htmlspecialchars(trim($_POST['firstName']));
    $last = htmlspecialchars(trim($_POST['lastName']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phoneNo']));
    $faculty = htmlspecialchars(trim($_POST['faculty']));
    $pass = $_POST['password'];
    $confirmPass = $_POST['confirmPassword'];

    if ($email && $pass === $confirmPass) {
        $hash = password_hash($pass, PASSWORD_BCRYPT);

        $stmt = $pdo->prepare("INSERT INTO tbllecture (staffID, firstName, lastName, email, phoneNo, facultyCode, password, dateCreated) 
                               VALUES (:lecturer_Id, :first, :last, :email, :phone, :faculty, :password, NOW())");
        $stmt->execute([
            ':lecturer_Id' => $id,
            ':first' => $first,
            ':last' => $last,
            ':email' => $email,
            ':phone' => $phone,
            ':faculty' => $faculty,
            ':password' => $hash
        ]);

        $message = "Lecturer registered successfully.";
    } else {
        $message = "Please ensure all fields are valid and passwords match.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lecturer Sign Up - Smart Attendance System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif;}
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            background: linear-gradient(135deg, #0f0d0d, #667eea);
            padding: 2rem;
        }
        .system-title {
            font-size: 26px;
            font-weight: 800;
            color: #FFFFFF;
            margin-bottom: 20px;
            text-align: center;
        }
        .signup-container {
            width: 100%;
            max-width: 500px;
            background: rgba(255, 255, 255, 0.1);
            padding: 2rem;
            border-radius: 20px;
            backdrop-filter: blur(14px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        h2 {
            text-align: center;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: #0f0d0d;
        }
        .form-pair {
            display: flex;
            gap: 1rem;
        }
        .form-group {
            flex: 1;
            margin-bottom: 1rem;
            position: relative;
        }
        label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }
        .form-control {
            width: 100%;
            padding: 10px 36px 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.6);
        }
        .form-control:focus {
            border-color: #6366f1;
            background: #fff;
            outline: none;
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 38px;
            cursor: pointer;
            color: #6b7280;
        }
        .submit-btn {
            width: 100%;
            background-color: #4f46e5;
            color: white;
            padding: 14px;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            margin-top: 1rem;
        }
        .submit-btn:hover {
            background-color: #3730a3;
        }
        .signup-link {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
    color: #111827; /* Make the text black */
    font-weight: bolder;
}
.signup-link a:hover {
    color: #4338ca;
    text-decoration: underline;
}

        .signup-link a {
            color: #ffffff;
            font-weight: 600;
            text-decoration: none;
        }
        .success-message {
            color: green;
            text-align: center;
            margin-bottom: 1rem;
        }
        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 1rem;
        }

        @media screen and (max-width: 520px) {
            .form-pair { flex-direction: column; }
            .signup-container { padding: 1.5rem; }
        }
    </style>
</head>
<body>

<div class="system-title"></div>

<div class="signup-container">
    <h2>LECTURER SIGN UP</h2>

    <?php if (!empty($message)): ?>
        <p class="<?= strpos($message, 'successfully') !== false ? 'success-message' : 'error-message' ?>">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="lecturerId">Staff ID</label>
            <input type="text" id="lecturerId" name="lecturerId" class="form-control" required>
        </div>

        <div class="form-pair">
            <div class="form-group">
                <label for="firstName">First Name</label>
                <input type="text" id="firstName" name="firstName" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="lastName">Last Name</label>
                <input type="text" id="lastName" name="lastName" class="form-control">
            </div>
        </div>

        <div class="form-pair">
            <div class="form-group">
                <label for="phoneNo">Phone Number</label>
                <input type="text" id="phoneNo" name="phoneNo" class="form-control">
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
        </div>

        <div class="form-group">
            <label for="faculty">Select Faculty</label>
            <select id="faculty" name="faculty" class="form-control" required>
                <option value="">-- Select Faculty --</option>
                <option value="CIT">Computing and IT</option>
                <!-- Add more if needed -->
            </select>
        </div>

        <div class="form-pair">
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
                <i class="fas fa-eye toggle-password" data-target="password"></i>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required>
                <i class="fas fa-eye toggle-password" data-target="confirmPassword"></i>
            </div>
        </div>

        <button type="submit" class="submit-btn">Register</button>
    </form>

    <p class="signup-link">Already have an account? <a href="index.php?request_site=login">Login</a></p>
</div>

<script>
    document.querySelectorAll('.toggle-password').forEach(icon => {
        icon.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    });
</script>

</body>
</html>
