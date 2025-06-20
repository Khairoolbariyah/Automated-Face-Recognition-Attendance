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
    $studentImage = '';

    // Validate required fields
    if (empty($matricNumber) || empty($firstName) || empty($lastName) || empty($phoneNo) || 
        empty($email) || empty($faculty) || empty($course) || empty($password) || empty($confirmPassword)) {
        echo "<script>alert('All fields are required.');</script>";
        exit();
    }

    // Check if email already exists
    $checkEmail = $pdo->prepare("SELECT * FROM tblstudents WHERE emailAddress = ?");
    $checkEmail->execute([$email]);
    if ($checkEmail->fetch()) {
        echo "<script>alert('Email already registered. Please use a different email.');</script>";
        exit();
    }

    // Check if matric number already exists
    $checkMatric = $pdo->prepare("SELECT * FROM tblstudents WHERE registrationNumber = ?");
    $checkMatric->execute([$matricNumber]);
    if ($checkMatric->fetch()) {
        echo "<script>alert('Matric number already registered.');</script>";
        exit();
    }

    // Check if passwords match
    if ($password !== $confirmPassword) {
        echo "<script>alert('Passwords do not match.');</script>";
        exit();
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Set image path
    $studentImage = $matricNumber . '/image1.png';

    try {
        // Begin transaction
        $pdo->beginTransaction();

        // Insert student record
        $stmt = $pdo->prepare("INSERT INTO tblstudents (registrationNumber, firstName, lastName, phoneNo, emailAddress, password, faculty, courseCode, studentImage) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$matricNumber, $firstName, $lastName, $phoneNo, $email, $hashedPassword, $faculty, $course, $studentImage]);

        // Create directory for student images
        $targetDir = __DIR__ . "/../../resources/labels/" . $matricNumber;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        // Save images if they exist
        if (!empty($_POST['images'])) {
            foreach ($_POST['images'] as $index => $base64) {
                if (!empty($base64)) {
                    $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $base64);
                    $imageData = base64_decode($base64);
                    $imageName = $targetDir . "/image" . ($index + 1) . ".png";
                    file_put_contents($imageName, $imageData);
                }
            }
        }

        // Commit transaction
        $pdo->commit();

        // Redirect to prevent form resubmission
        header("Location: index.php?request_site=login&success=1");
        exit();
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        echo "<script>alert('Error: " . addslashes($e->getMessage()) . "');</script>";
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
        .error { color: red; font-size: 14px; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="container" id="signUp">
        <h2 class="system-title">SMART ATTENDANCE SYSTEM</h2>
        <h1 class="form-title title">Student Sign Up</h1>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Student registered successfully!</div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="form-container" id="signupForm">
            <div class="form-group">
                <label>Matric Number</label>
                <input type="text" id="matricNumber" name="registrationNumber" class="form-control" required>
                <div id="matricError" class="error"></div>
            </div>
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="firstName" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="lastName" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phoneNo" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="emailAddress" class="form-control" required>
                <div id="emailError" class="error"></div>
            </div>
            <div class="form-group">
                <label>Select Faculty</label>
                <select name="faculty" class="form-control" required>
                    <option value="">-- Select Faculty --</option>
                    <option value="CIT">Computing and Information Technology</option>
                </select>
            </div>
            <div class="form-group">
                <label>Select Course</label>
                <select name="course" class="form-control" required>
                    <option value="">-- Select Course --</option>
                    <option value="BCT">Computer Technology</option>
                </select>
            </div>
            <div class="form-group password-container">
                <label>Password</label>
                <input type="password" id="password" name="password" class="form-control" required minlength="8">
                <i class="fas fa-eye toggle-password" toggle="#password"></i>
            </div>
            <div class="form-group password-container">
                <label>Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" required>
                <i class="fas fa-eye toggle-password" toggle="#confirmPassword"></i>
                <div id="passwordError" class="error"></div>
            </div>

            <!-- Camera Section -->
            <div class="form-group">
                <label>Take 5 Photos</label>
                <video id="video" autoplay playsinline></video>
                <canvas id="canvas" style="display:none;"></canvas>
                <div class="camera-controls">
                    <button type="button" onclick="startCamera()">Start Camera</button>
                    <button type="button" onclick="captureMultiple()">Capture 5 Images</button>
                </div>
                <div id="cameraError" class="error"></div>
            </div>

            <!-- Hidden image fields -->
            <input type="hidden" name="images[]" id="img1">
            <input type="hidden" name="images[]" id="img2">
            <input type="hidden" name="images[]" id="img3">
            <input type="hidden" name="images[]" id="img4">
            <input type="hidden" name="images[]" id="img5">

            <button type="submit" class="submit-btn" id="submitBtn">Register</button>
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
        let imagesCaptured = 0;

        function startCamera() {
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(stream => {
                    video.srcObject = stream;
                    document.getElementById('cameraError').textContent = '';
                })
                .catch(err => {
                    document.getElementById('cameraError').textContent = "Unable to access camera: " + err;
                });
        }

        function captureMultiple() {
            if (!video.srcObject) {
                document.getElementById('cameraError').textContent = "Please start camera first";
                return;
            }

            let count = 0;
            const context = canvas.getContext("2d");

            function captureNext() {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                const dataUrl = canvas.toDataURL("image/png");
                imgInputs[count].value = dataUrl;
                count++;
                imagesCaptured = count;
                
                if (count < 5) {
                    setTimeout(captureNext, 500);
                } else {
                    document.getElementById('cameraError').textContent = "";
                    alert("5 images already captured successfully!");
                }
            }

            captureNext();
        }

        // Form validation
        document.getElementById('signupForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            let valid = true;

            // Check passwords match
            if (password !== confirmPassword) {
                document.getElementById('passwordError').textContent = "Passwords do not match";
                valid = false;
            } else {
                document.getElementById('passwordError').textContent = "";
            }

            // Check if all images are captured
            if (imagesCaptured < 5) {
                document.getElementById('cameraError').textContent = "Please capture all 5 images";
                valid = false;
            }

            if (!valid) {
                e.preventDefault();
            } else {
                // Disable submit button to prevent double submission
                document.getElementById('submitBtn').disabled = true;
            }
        });
    </script>
</body>
</html>