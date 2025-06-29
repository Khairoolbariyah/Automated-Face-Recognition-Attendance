<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup Selection</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #ffffff, #667eea);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 480px;
        }

        .system-title {
            font-size: 1.6rem;
            font-weight: bold;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .form-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #34495e;
            margin: 10px 0 20px 0;
        }

        .role-selection-info {
            font-size: 1rem;
            color: #666;
            margin-bottom: 25px;
        }

        .signup-selection {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            padding: 12px 24px;
            min-width: 140px;
            border: none;
            border-radius: 8px;
            background-color: #6c63ff;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .btn i {
            margin-right: 8px;
        }

        .btn:hover {
            background-color: #4834d4;
        }

        .signup-link {
            font-size: 0.95rem;
            color: #333;
        }

        .signup-link a {
            color: #6c63ff;
            text-decoration: none;
            font-weight: 600;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="system-title">SMART ATTENDANCE SYSTEM</h2>
    <h1 class="form-title">Sign Up</h1>
    <p class="role-selection-info">Who are you signing up as today?</p>

    <div class="signup-selection">
        <a href="index.php?request_site=student_signup" class="btn">
            <i class="fas fa-user-graduate"></i> Student
        </a>
        <a href="index.php?request_site=lecturer_signup" class="btn">
            <i class="fas fa-chalkboard-teacher"></i> Lecturer
        </a>
    </div>

    <p class="signup-link">
        Already have an account? <a href="index.php?request_site=login">Login</a>
    </p>
</div>

</body>
</html>
