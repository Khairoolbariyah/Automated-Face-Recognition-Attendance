<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup Selection</title>
    <link rel="stylesheet" href="/Face-Recognition-Attendance-System-main/resources/assets/css/login_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="container" id="signIn">
    <h2 class="system-title">SMART ATTENDANCE SYSTEM</h2>
    <h1 class="form-title">Sign Up </h1>
    <p class="role-selection-info">Who are you signing up as today?</p>


    <div class="signup-selection">
        <a href="index.php?request_site=student_signup" class="btn">
            <i class="fas fa-user-graduate"></i>   Student
        </a>
        <a href="index.php?request_site=lecturer_signup" class="btn">
             <i class="fas fa-chalkboard-teacher"></i>   Lecturer
        </a>
</div>

    <p class="signup-link">
        Already have an account? <a href="index.php?request_site=login">Login</a>
    </p>
</div>

<style>
    .signup-selection 
    {
    display: flex;
    justify-content: center;
    gap: 1.5rem;
    margin: 20px 0;
    flex-wrap: wrap;
    }

    .role-selection-info
    {
    text-align: center;
    margin-bottom: 20px;
    font-size: 1rem;
    color: #333;
    }
    .btn {
        font-size:1.1rem;
        border-radius:10px;
        outline:none;
        min-width: 150px;
        padding: 10px 20px;
        text-align: center;
        text-decoration: none;
        color: black;
        background-color:rgb(125, 125, 235);
        border-radius: 5px;
        cursor:pointer;
        transition:0.9s;
        margin-top:0.4em;
        font-weight: 600;
        margin-right: 8px;
    }
    .btn:hover {
        background:#07001f;
        color:white;
    }
</style>

</body>
</html>
