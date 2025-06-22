<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $registrationNumber = $_POST['registrationNumber'];
    $courseCode = $_POST['course'];
    $faculty = $_POST['faculty'];
    $dateRegistered = date("Y-m-d");

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $imageFileNames = [];

    $folderPath = "resources/labels/{$registrationNumber}/";
    if (!file_exists($folderPath)) {
        mkdir($folderPath, 0777, true);
    }

    for ($i = 1; $i <= 5; $i++) {
        if (!empty($_POST["capturedImage$i"])) {
            $base64Data = explode(',', $_POST["capturedImage$i"])[1];
            $imageData = base64_decode($base64Data);
            $labelName = "{$i}.png";
            file_put_contents($folderPath . $labelName, $imageData);
            $imageFileNames[] = $labelName;
        }
    }

    $imagesJson = json_encode($imageFileNames);

    $checkQuery = $pdo->prepare("SELECT COUNT(*) FROM tblstudents WHERE registrationNumber = :registrationNumber");
    $checkQuery->execute([':registrationNumber' => $registrationNumber]);
    $count = $checkQuery->fetchColumn();

    if ($count > 0) {
        $_SESSION['message'] = "A student with Registration No: $registrationNumber already exists.";
        $_SESSION['message_type'] = "error";
    } else {
        try {
            $insertQuery = $pdo->prepare("INSERT INTO tblstudents 
                (firstName, lastName, email, password, registrationNumber, faculty, courseCode, studentImage, dateRegistered)
                VALUES 
                (:firstName, :lastName, :email, :password, :registrationNumber, :faculty, :courseCode, :studentImage, :dateRegistered)
            ");

            $insertQuery->execute([
                ':firstName' => $firstName,
                ':lastName' => $lastName,
                ':email' => $email,
                ':password' => $hashedPassword,
                ':registrationNumber' => $registrationNumber,
                ':faculty' => $faculty,
                ':courseCode' => $courseCode,
                ':studentImage' => $imagesJson,
                ':dateRegistered' => $dateRegistered
            ]);

            $_SESSION['message'] = "Registration successful! You can now log in.";
            $_SESSION['message_type'] = "success";
            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            $_SESSION['message'] = "Database error: " . $e->getMessage();
            $_SESSION['message_type'] = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Sign Up</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="resources/images/logo/attnlg.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            background: linear-gradient(135deg, rgb(242, 242, 243), #764ba2);
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .signup-container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        input:focus, select:focus {
            border-color: #667eea;
            outline: none;
        }

        .btn-submit {
            width: 100%;
            background: #667eea;
            color: #fff;
            padding: 14px;
            border: none;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-submit:hover {
            background: #556cd6;
        }

        .message {
            background: #eaf6ea;
            border: 1px solid #3cb371;
            color: #2f6627;
            padding: 10px 15px;
            margin-bottom: 15px;
            border-radius: 6px;
            text-align: center;
        }

        .error-text {
            color: red;
            font-size: 13px;
            margin-top: -5px;
            margin-bottom: 10px;
            display: none;
        }

        .image-box, #camera-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            gap: 10px;
            border: 2px dashed #bbb;
            border-radius: 8px;
            padding: 20px;
            cursor: pointer;
            margin: 20px 0;
        }

        #multiple-images {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        #multiple-images img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>
<div class="signup-container">
    <?php if (isset($_SESSION['message'])): ?>
        <div class="message <?= $_SESSION['message_type'] ?? '' ?>">
            <?= $_SESSION['message']; unset($_SESSION['message'], $_SESSION['message_type']); ?>
        </div>
    <?php endif; ?>

    <form method="POST" id="signupForm">
        <h2>Create Your Account</h2>

        <input type="text" name="firstName" placeholder="First Name" required>
        <input type="text" name="lastName" placeholder="Last Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Create Password" required>
        <input type="text" name="registrationNumber" id="registrationNumber" placeholder="Registration Number" required>
        <p id="error" class="error-text">Invalid characters in registration number.</p>

        <select required name="faculty">
            <option value="" selected>Select Faculty</option>
            <?php
            $facultyNames = getFacultyNames();
            foreach ($facultyNames as $faculty) {
                echo '<option value="' . $faculty["facultyCode"] . '">' . $faculty["facultyName"] . '</option>';
            }
            ?>
        </select>

        <select required name="course">
            <option value="" selected>Select Course</option>
            <?php
            $courseNames = getCourseNames();
            foreach ($courseNames as $course) {
                echo '<option value="' . $course["courseCode"] . '">' . $course["name"] . '</option>';
            }
            ?>
        </select>

        <h3>Take 5 Face Images</h3>

        <div class="image-box" onclick="startCamera()">
            <img src="resources/images/default.png" alt="Tap to Start Camera">
            <small>Click to activate camera</small>
        </div>

        <div id="camera-wrapper" style="display: none;">
            <video id="camera" width="100%" autoplay playsinline></video>
            <button type="button" onclick="captureImage()" class="btn-submit">Capture</button>
        </div>

        <div id="multiple-images"></div>

        <input type="hidden" name="capturedImage1">
        <input type="hidden" name="capturedImage2">
        <input type="hidden" name="capturedImage3">
        <input type="hidden" name="capturedImage4">
        <input type="hidden" name="capturedImage5">

        <button type="submit" class="btn-submit">Sign Up</button>
    </form>
</div>

<script>
const registrationNumberInput = document.getElementById('registrationNumber');
const errorMessage = document.getElementById('error');
const invalidCharacters = /[\\/:*?"<>|]/g;

registrationNumberInput.addEventListener('input', () => {
    const originalValue = registrationNumberInput.value;
    const sanitizedValue = originalValue.replace(invalidCharacters, '');

    if (originalValue !== sanitizedValue) {
        errorMessage.style.display = 'inline';
        errorMessage.textContent = 'Invalid characters removed.';
    } else {
        errorMessage.style.display = 'none';
    }

    registrationNumberInput.value = sanitizedValue;
});

let capturedCount = 0;

function startCamera() {
    const video = document.getElementById('camera');
    const wrapper = document.getElementById('camera-wrapper');

    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => {
            video.srcObject = stream;
            wrapper.style.display = 'flex';
        })
        .catch(err => alert("Camera access denied: " + err));
}

function captureImage() {
    if (capturedCount >= 5) {
        alert("You’ve already captured 5 images.");
        return;
    }

    const video = document.getElementById('camera');
    const canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);

    const imageData = canvas.toDataURL('image/png');

    const img = document.createElement('img');
    img.src = imageData;
    document.getElementById('multiple-images').appendChild(img);

    document.querySelector(`input[name="capturedImage${capturedCount + 1}"]`).value = imageData;

    capturedCount++;
}
</script>
</body>
</html>
