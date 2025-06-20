<?php
require_once __DIR__ . '/../../database/database_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricNumber = $_POST['registrationNumber'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $phoneNo = $_POST['phoneNo'];
    $email = $_POST['emailAddress'];
    $faculty = $_POST['faculty'];
    $course = $_POST['course'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $studentImage = ''; // or some path if you're setting it


    // ✅ Check if email already exists
    $check = $pdo->prepare("SELECT * FROM tblstudents WHERE emailAddress = ?");
    $check->execute([$email]);
    $result = $check->fetchAll(PDO::FETCH_ASSOC);

    if (count($result) > 0) {
        echo "<script>alert('Email already registered. Please use a different email.');</script>";
        exit();
    }


    // ✅ Check if passwords match
    if ($password !== $confirmPassword) {
        echo "<script>alert('Passwords do not match.');</script>";
        exit();
    }

    // ✅ Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $studentImage = $matricNumber . '/image1.png'; // relative path inside /labels/

    // ✅ Insert into tblstudent
    $stmt = $pdo->prepare("INSERT INTO tblstudents (registrationNumber, firstName, lastName, phoneNo, emailAddress, password, faculty, courseCode, studentImage) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $success = $stmt->execute([$matricNumber, $firstName, $lastName, $phoneNo, $email, $hashedPassword, $faculty, $course, $studentImage]);

    if ($success) {
        echo "<script>alert('Student registered successfully!'); window.location.href = 'index.php?request_site=login';</script>";
    } else {
        echo "<script>alert('Error while registering student.');</script>";
    }

    if ($stmt->execute()) {
        // ✅ Save images
        $matricNumber = $_POST['registrationNumber'];;
        $targetDir = __DIR__ . "/../../resources/labels/" . $matricNumber;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        if (!empty($_POST['images'])) {
            foreach ($_POST['images'] as $index => $base64) {
                $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $base64);
                $imageData = base64_decode($base64);
                $imageName = $targetDir . "/image" . ($index + 1) . ".png";
                file_put_contents($imageName, $imageData);
            }
        }

        echo "<script>alert('Student registered successfully!'); window.location.href = 'index.php?request_site=login';</script>";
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
        .form-group { margin-bottom: 15px; }
        .form-control {
            width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;
        }
        .form-container { max-width: 500px; margin: auto; }
        video, canvas { width: 100%; border-radius: 10px; margin-top: 10px; }
        .camera-controls { text-align: center; margin-top: 10px; }
        .submit-btn {
            width: 100%; background-color: rgb(125, 125, 235); color: white;
            padding: 10px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s;
        }
        .submit-btn:hover { background-color: #07001f; }
        .title { text-align: center; }
        .password-container { position: relative; }
        .password-container input { width: 100%; padding-right: 40px; }
        .toggle-password {
            position: absolute; top: 70%; right: 10px; transform: translateY(-50%);
            cursor: pointer; color: #000; font-size: 18px;
        }
        .toggle-password:hover { color: #333; }
    </style>
</head>
<body>
    <div class="container" id="signUp">
        <h2 class="system-title">SMART ATTENDANCE SYSTEM</h2>
        <h1 class="form-title title">Student Sign Up</h1>

        <form method="POST" enctype="multipart/form-data" class="form-container">
            <div class="form-group"><label>Matric Number</label>
                <input type="text" id="matricNumber" name="registrationNumber" class="form-control" required>
            </div>
            <div class="form-group"><label>First Name</label>
                <input type="text" name="firstName" class="form-control" required>
            </div>
            <div class="form-group"><label>Last Name</label>
                <input type="text" name="lastName" class="form-control" required>
            </div>
            <div class="form-group"><label>Phone Number</label>
                <input type="text" name="phoneNo" class="form-control" required>
            </div>
            <div class="form-group"><label>Email Address</label>
                <input type="email" name="emailAddress" class="form-control" required>
            </div>
            <div class="form-group"><label>Select Faculty</label>
                <select name="faculty" class="form-control" required>
                    <option value="">-- Select Faculty --</option>
                    <option value="CIT">Computing and Information Technology</option>
                </select>
            </div>
            <div class="form-group"><label>Select Course</label>
                <select name="course" class="form-control" required>
                    <option value="">-- Select Course --</option>
                    <option value="BCT">Computer Technology</option>
                </select>
            </div>
            <div class="form-group password-container"><label>Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
                <i class="fas fa-eye toggle-password" toggle="#password"></i>
            </div>
            <div class="form-group password-container"><label>Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required>
                <i class="fas fa-eye toggle-password" toggle="#confirmPassword"></i>
            </div>

            <!-- 📷 Camera Section -->
            <div class="form-group">
                <label>Take 5 Photos</label>
                <video id="video" autoplay playsinline></video>
                <canvas id="canvas" style="display:none;"></canvas>
                <div class="camera-controls">
                    <button type="button" onclick="startCamera()">Start Camera</button>
                    <button type="button" onclick="captureMultiple()">Capture 5 Images</button>
                </div>
            </div>

            <!-- Hidden image fields -->
            <input type="hidden" name="images[]" id="img1">
            <input type="hidden" name="images[]" id="img2">
            <input type="hidden" name="images[]" id="img3">
            <input type="hidden" name="images[]" id="img4">
            <input type="hidden" name="images[]" id="img5">

            <button type="submit" class="submit-btn">Register</button>
        </form>

        <p class="signup-link title">Already have an account?
            <a href="index.php?request_site=login">Login</a>
        </p>
    </div>

    <script>
        // Password visibility toggle
        document.querySelectorAll('.toggle-password').forEach(icon => {
            icon.addEventListener('click', function () {
                const input = document.querySelector(this.getAttribute('toggle'));
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        });

        // Camera and capture logic
        const video = document.getElementById("video");
        const canvas = document.getElementById("canvas");
        const imgInputs = [
            document.getElementById("img1"),
            document.getElementById("img2"),
            document.getElementById("img3"),
            document.getElementById("img4"),
            document.getElementById("img5")
        ];

        function startCamera() {
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(stream => {
                    video.srcObject = stream;
                })
                .catch(err => {
                    alert("Unable to access camera: " + err);
                });
        }

        function captureMultiple() {
            let count = 0;
            const context = canvas.getContext("2d");

            function captureNext() {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                const dataUrl = canvas.toDataURL("image/png");
                imgInputs[count].value = dataUrl;
                count++;
                if (count < 5) {
                    setTimeout(captureNext, 500);
                } else {
                    alert("5 images captured. You can now register.");
                }
            }

            captureNext();
        }
    </script>
</body>
</html>
