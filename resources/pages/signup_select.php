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
            background: linear-gradient(135deg, #0f0d0d, #667eea);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 2.5rem 2rem;
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .system-title {
            font-size: 1.5rem;
            font-weight: bold;
           margin-bottom: 0.7rem;
            color: #0f0d0d;
        }

        .form-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f0d0d;
            text-align: center;
            margin-bottom: 0.7rem;
        }

        .role-selection-info {
            font-size: 1rem;
            color: #ffffff;
            text-align: center;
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
            color: #0f0d0d;
            text-align: center;
            font-weight: bolder;
        }

        .signup-link a {
            color: #ffffff;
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
    <h2 class="system-title">SMART ATTENDANCE SYSTEM SIGN UP</h2>
    <h1 class="form-title"></h1>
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
