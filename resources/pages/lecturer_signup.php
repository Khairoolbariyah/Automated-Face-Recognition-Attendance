<?php
require_once __DIR__ . '/../../database/database_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $staffId = $_POST['staffId'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $phoneNo = $_POST['phoneNo'];
    $email = $_POST['emailAddress'];
    $faculty = $_POST['faculty'];
    $course = $_POST['course'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    // Check if email already exists
    $check = $conn->prepare("SELECT * FROM tbllecture WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
     echo "<script>alert('Email already registered. Please use a different email.');</script>";
     exit();    
    }

    // Step 2: Hash the password securely
    if ($password !== $confirmPassword) {
        echo "<script>alert('Passwords do not match.');</script>";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert into database
        $stmt = $conn->prepare("INSERT INTO tbllecture (staffId, firstName, lastName, phoneNo, email, password, faculty, course) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $staffId, $firstName, $lastName, $phoneNo, $email, $hashedPassword, $faculty, $course);

        if ($stmt->execute()) {
            echo "<script>alert('Lecturer registered successfully!'); window.location.href = 'index.php?request_site=login';</script>";
        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lecturer Sign Up</title>
    <link rel="stylesheet" href="/Face-Recognition-Attendance-System-main/resources/assets/css/login_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .form-group {
            margin-bottom: 15px;
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .form-container {
            max-width: 500px;
            margin: auto;
        }

        .submit-btn {
            width: 100%;
            background-color: rgb(125, 125, 235);
            color: white;
            padding: 10px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background-color: #07001f;
        }

        .title {
            text-align: center;
        }

        .toggle-password {
            position: absolute;
            top: 70%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #000;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="container" id="signUp">
        <h2 class="system-title">SMART ATTENDANCE SYSTEM</h2>
        <h1 class="form-title title">Lecturer Sign Up</h1>

        <form method="POST" class="form-container">
            <div class="form-group">
                <label for="staffId">Staff ID</label>
                <input type="text" id="staffId" name="staffId" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="firstName">First Name</label>
                <input type="text" id="firstName" name="firstName" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="lastName">Last Name</label>
                <input type="text" id="lastName" name="lastName" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="phoneNo">Phone Number</label>
                <input type="text" id="phoneNo" name="phoneNo" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="emailAddress" name="emailAddress" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="faculty">Select Faculty</label>
                <select id="faculty" name="faculty" class="form-control" required>
                    <option value="">-- Select Faculty --</option>
                    <option value="CIT">Computing and Information Technology</option>
                </select>
            </div>

            <div class="form-group">
                <label for="course">Select Course</label>
                <select id="course" name="course" class="form-control" required>
                    <option value="">-- Select Course --</option>
                    <option value="BCT">Computer Technology</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
                <i class="fa fa-eye toggle-password" toggle="#password"></i>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required>
                <i class="fa fa-eye toggle-password" toggle="#confirmPassword"></i>
            </div>

            <button type="submit" class="submit-btn">Register</button>
        </form>

        <p class="signup-link title">
            Already have an account? <a href="index.php?request_site=login">Login</a>
        </p>
    </div>

    <script>
        const toggleIcons = document.querySelectorAll('.toggle-password');
        toggleIcons.forEach(icon => {
            icon.addEventListener('click', function () {
                const input = document.querySelector(this.getAttribute('toggle'));
                if (input.type === "password") {
                    input.type = "text";
                    this.classList.remove('fa-eye');
                    this.classList.add('fa-eye-slash');
                } else {
                    input.type = "password";
                    this.classList.remove('fa-eye-slash');
                    this.classList.add('fa-eye');
                }
            });
        });
    </script>
</body>
</html>
