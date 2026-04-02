<?php
function user()
{
    if (isset($_SESSION['user'])) {
        return (object) $_SESSION['user'];
    }
    return null;
}

function getFacultyNames()
{
    global $pdo;
    $sql = "SELECT * FROM tblfaculty";
    $stmt = $pdo->query($sql);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $facultyNames = array();
    if ($result) {
        foreach ($result as $row) {
            $facultyNames[] = $row;
        }
    }

    return $facultyNames;
}
function getLectureNames()
{
    global $pdo;
    $sql = "SELECT Id, firstName, lastName FROM tbllecture";
    $stmt = $pdo->query($sql);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $lectureNames = array();
    if ($result) {
        foreach ($result as $row) {
            $lectureNames[] = $row;
        }
    }

    return $lectureNames;
}
function getCourseNames()
{
    global $pdo;
    $sql = "SELECT * FROM tblcourse";
    $stmt = $pdo->query($sql);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $courseNames = array();
    if ($result) {
        foreach ($result as $row) {
            $courseNames[] = $row;
        }
    }

    return $courseNames;
}
function getLectureTittle()
{
    $sql = "SELECT lecture_title FROM tblcourseregistration";
    $result =  fetch($sql);

    $lecture_title = array();
    if ($result) {
        foreach ($result as $row) {
            $lecture_title[] = $row;
        }
    }

    return $lecture_title;
}
function getUnitNames()
{
    $sql = "SELECT unitCode,name FROM tblunit";
    $result = fetch($sql);

    $unitNames = array();
    if ($result) {
        foreach ($result as $row) {
            $unitNames[] = $row;
        }
    }

    return $unitNames;
}

function showMessage(): void
{
    if (isset($_SESSION['message'])) {
        echo " <div id='messageDiv' class='messageDiv' >{$_SESSION['message']}</div>";
        echo `<script>
        
         var messageDiv = document.getElementById('messageDiv');
    messageDiv.style.opacity = 1;
    setTimeout(function() {
      messageDiv.style.opacity = 0;
    }, 5000);
        </script>`;

        unset($_SESSION['message']);
    }
}


function total_rows($tablename)
{
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM {$tablename}");
    $total_rows = $stmt->rowCount();
    echo $total_rows;
}

function fetch($sql, $params = [])
{
    global $pdo;

    if (!empty($params)) {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}



function fetchStudentRecordsFromDatabase($courseCode, $unitCode)
{
    $studentRows = array();

    $query = "SELECT * FROM tblattendance WHERE course = '$courseCode' AND unit = '$unitCode'";
    $result = fetch($query);

    if ($result) {
        foreach ($result as $row) {
            $studentRows[] = $row;
        }
    }

    return $studentRows;
}

function js_asset($links = [])
{
    if ($links) {
        foreach ($links as $link) {
            echo "<script src='resources/assets/javascript/{$link}.js'>
        </script>";
        }
    }
}


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendAttendanceNotification($studentID, $status, $unitCode, $date) {
    global $pdo;

    // Get student + unit name
    $stmt = $pdo->prepare("
        SELECT s.email, s.firstName, s.lastName, u.name AS unitName
        FROM tblstudents s
        CROSS JOIN tblunit u
        WHERE s.registrationNumber = :reg AND u.unitCode = :unitCode
    ");
    $stmt->execute([
        'reg' => $studentID,
        'unitCode' => $unitCode
    ]);
    $student = $stmt->fetch();

    if (!$student) return false;

    $email = $student['email'];
    $name = $student['firstName'] . ' ' . $student['lastName'];
    $unitName = $student['unitName'];  // e.g. "Data Structures"
    $statusText = ucfirst($status);   // Present → Present
    $color = ($status === 'present') ? 'green' : 'red';

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 's221021303@studentmail.unimap.edu.my';
        $mail->Password   = 'rmhp gsku kuav cdrq';  // ⚠️ Should move this to env config
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('s221021303@studentmail.unimap.edu.my', 'Smart Attendance System');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "Attendance Notification for $unitName";
        $mail->Body = "
            <p>Hi <strong>$name</strong>,</p>
            <p>This is to inform you that on <strong>$date</strong>, your attendance for the unit <strong>$unitName</strong> ($unitCode) was marked as:</p>
            <p style='color:$color; font-size: 18px;'><strong>$statusText</strong></p>
            <p>If this is incorrect, please contact your lecturer.</p>
            <br>
            <p>Regards,<br>Smart Attendance System</p>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error (StudentID: $studentID): {$mail->ErrorInfo}");
        return false;
    }
}
