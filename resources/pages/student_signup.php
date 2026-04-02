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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Sign Up</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="icon" href="resources/images/logo/attnlg.png">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #0f0d0d, #667eea);
      padding: 1rem;
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      padding: 2rem;
      backdrop-filter: blur(14px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      color: #111827;
      border: 1px solid rgba(255, 255, 255, 0.2);
      width: 100%;
      max-width: 600px;
    }

    h2 {
      text-align: center;
      font-size: 1.75rem;
      font-weight: bolder;
      margin-bottom: 1.5rem;
      color: #ffffff;
    }

    .form-pair {
      display: flex;
      gap: 0.7rem;
    }

    .input-group {
      background: rgba(255, 255, 255, 0.2);
      display: flex;
      align-items: center;
      padding: 10px 36px 10px 12px;
      margin-bottom: 1rem;
      border-radius: 12px;
      border: 1px solid rgba(255, 255, 255, 0.3);
      transition: 0.3s;
      position: relative;
      font-size: 0.95rem;
      flex: 1;
    }

    .input-group i {
      color: #111827;
      margin-right: 10  px;
    }

    .input-group input {
      border: none;
      background: transparent;
      outline: none;
      font-size: 0.95rem;
      flex: 1;
      color: #e5e7eb;
    }

    .input-group input::placeholder {
      color: #e5e7eb;
    }

    .input-group.password i:last-child {
      margin-left: auto;
      cursor: pointer;
    }

    select {
      width: 100%;
      padding: 12px 14px;
      margin-bottom: 1rem;
      border: 1px solid #d1d5db;
      border-radius: 10px;
      font-size: 15px;
      background: rgba(255, 255, 255, 0.2);
      color:rgb(0, 2, 6);
      transition: 0.3s;
      font-weight: bolder;
    }

    select:focus {
      border-color: #667eea;
      background: #fff;
      outline: none;
    }
    .btn-submit {
      width: 100%;
      margin-top: 25px;
      background: #4f46e5;
      color: #fff;
      padding: 14px;
      font-size: 16px;
      font-weight: 600;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .btn-submit:hover {
      background: #3730a3;
    }

    .image-box {
      margin-top: 25px;
      border: 2px dashed #cbd5e1;
      border-radius: 12px;
      padding: 20px;
      text-align: center;
      cursor: pointer;
      transition: border 0.3s ease;
    }

    .image-box:hover {
      border-color: #6366f1;
    }

    .image-box img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 8px;
    }

    #camera-wrapper {
      margin-top: 20px;
      display: none;
      flex-direction: column;
      gap: 10px;
      align-items: center;
    }

    #multiple-images {
      display: flex;
      flex-wrap: wrap;
      margin-top: 15px;
      gap: 8px;
    }

    #multiple-images img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid #d1d5db;
    }

    .message {
      padding: 12px 16px;
      background-color: #ecfdf5;
      border: 1px solid #10b981;
      color: #065f46;
      border-radius: 8px;
      text-align: center;
      margin-bottom: 15px;
    }

    .error-text {
      color: #dc2626;
      font-size: 13px;
      margin-top: 5px;
      display: none;
    }

    .back-to-login {
      margin-top: 20px;
      text-align: center;
      font-size: 14px;
      color: #111827;
      font-weight: bolder;
    }

    .back-to-login a {
      color: #ffffff;
      text-decoration: none;
      font-weight: bolder;
      transition: color 0.3s ease;
    }

    .back-to-login a:hover {
      color: #4338ca;
    }
    .toggle-password {
            position: absolute;
            right: 12px;
            top: 38px;
            cursor: pointer;
            color: #6b7280;
        }
  </style>
</head>
<body>
  <div class="glass-card">
    <?php if (isset($_SESSION['message'])): ?>
      <div class="message <?= $_SESSION['message_type'] ?? '' ?>">
        <?= $_SESSION['message']; unset($_SESSION['message'], $_SESSION['message_type']); ?>
      </div>
    <?php endif; ?>

    <form method="POST" id="signupForm">
      <h2>Create Your Account</h2>

      <div class="form-pair">
      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" name="firstName" placeholder="First Name" required>
      </div>
      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" name="lastName" placeholder="Last Name" required>
      </div>
    </div>

    <div class="form-pair">
      <div class="input-group">
      <i class="fas fa-envelope"></i>
      <input type="email" name="email" placeholder="Email Address" required>
    </div>

    <div class="input-group password">
      <i class="fas fa-lock"></i>
      <input type="password" name="password" id="passwordField" placeholder="Create Password" required>
      <i class="fas fa-eye" id="togglePassword" onclick="togglePassword()"></i>
    </div>
    </div>
    
      <div class="input-group">
      <i class="fas fa-id-card"></i>
      <input type="text" name="registrationNumber" id="registrationNumber" placeholder="Registration Number" required>
    </div>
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

      <div id="camera-wrapper">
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
      <p class="back-to-login">
        Already have an account? <a href="login.php">Log In</a>
      </p>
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