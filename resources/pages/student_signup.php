<?php
// If form submitted, handle processing here (can be added in next step)
require_once __DIR__ . '/../../database/database_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricNumber = $_POST['registrationNumber'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $phoneNo = $_POST['phoneNo'];
    $email = $_POST['email'];
    $faculty = $_POST['faculty'];
    $course = $_POST['course'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $studentImage = $_POST['studentImage'];

    // ✅ Step 1: Check if email already exists
    $check = $conn->prepare("SELECT * FROM tblstudent WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already registered. Please use a different email.');</script>";
        exit();
    }

    // ✅ Step 2: Check if passwords match
    if ($password !== $confirmPassword) {
        echo "<script>alert('Passwords do not match.');</script>";
        exit();
    }

    // ✅ Step 3: Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Step 4: Insert into tblstudent
    $stmt = $conn->prepare("INSERT INTO tblstudent (registrationNumber, firstName, lastName, phoneNo, email, password, faculty, course, photo) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $matricNumber, $firstName, $lastName, $phoneNo, $email, $hashedPassword, $faculty, $course, $studentImage);

    if ($stmt->execute()) {
    // ✅ Start session and store student login info
    session_start();
    $_SESSION['user'] = [
        'id' => $conn->insert_id,       // ID of the new student
        'email' => $email,
        'name' => $firstName,
        'role' => 'student'
    ];

    // ✅ Redirect to student dashboard
    echo "<script>alert('Student registered successfully! Redirecting to dashboard...'); window.location.href = 'index.php?request_site=dashboard_content';</script>";
    exit();
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Sign Up</title>
    <link rel="stylesheet" href="/Face-Recognition-Attendance-System-main/resources/assets/css/login_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .form-group {
            margin-bottom: 15px;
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

        video, canvas {
            width: 100%;
            border-radius: 10px;
            margin-top: 10px;
        }

        .camera-controls {
            text-align: center;
            margin-top: 10px;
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

        .password-container {
            position: relative;
        }

        .password-container input {
            width: 100%;
            padding-right: 40px;
        }

        .toggle-password 
        {
            position: absolute;
            top: 70%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #000;
            font-size: 18px;
        }
        .toggle-password:hover 
        {
            color: #333; /* Slightly darker on hover */
        }


    </style>
</head>
<body>
    <div class="container" id="signUp">
        <h2 class="system-title">SMART ATTENDANCE SYSTEM</h2>
        <h1 class="form-title title">Student Sign Up</h1>

        <form method="POST" enctype="multipart/form-data" class="form-container">
            <div class="form-group">
                <label for="matricNumber">Matric Number</label>
                <input type="text" id="matricNumber" name="registrationNumber" class="form-control" required>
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
                <input type="email" id="email" name="email" class="form-control" required>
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

            <!-- 👇 ADDED PASSWORD FIELD WITH EYE ICON -->
            <div class="form-group password-container">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
                <i class="fas fa-eye toggle-password" toggle="#password"></i>
            </div>

            <!-- 👇 ADDED CONFIRM PASSWORD FIELD WITH EYE ICON -->
            <div class="form-group password-container">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required>
                <i class="fas fa-eye toggle-password" toggle="#confirmPassword"></i>
            </div>

            <div class="form-group">
                <label>Take Photo</label>
                <video id="camera" autoplay></video>
                <canvas id="snapshot" style="display:none;"></canvas>
                <input type="hidden" name="studentImage" id="studentImage">
                <div class="camera-controls">
                    <button type="button" onclick="captureImage()">Capture</button>
                </div>
            </div>

            <button type="submit" class="submit-btn">Register</button>
        </form>

        <p class="signup-link title">
            Already have an account? <a href="index.php?request_site=login">Login</a>
        </p>
    </div>

    <script>
        // 👇 TOGGLE PASSWORD VISIBILITY SCRIPT
        document.querySelectorAll('.toggle-password').forEach(function (icon) {
            icon.addEventListener('click', function () {
                const input = document.querySelector(this.getAttribute('toggle'));
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);

                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        });

        // 📷 CAMERA SCRIPT
        const camera = document.getElementById('camera');
        const snapshot = document.getElementById('snapshot');
        const studentImage = document.getElementById('studentImage');

        navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => {
                camera.srcObject = stream;
            })
            .catch(error => {
                alert("Unable to access camera.");
            });

        function captureImage() {
            const context = snapshot.getContext('2d');
            snapshot.width = camera.videoWidth;
            snapshot.height = camera.videoHeight;
            context.drawImage(camera, 0, 0, snapshot.width, snapshot.height);
            const data = snapshot.toDataURL('image/png');
            studentImage.value = data;
            alert("Photo captured!");
        }
    </script>
</body>
</html>
