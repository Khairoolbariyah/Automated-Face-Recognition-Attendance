<?php
//require_once __DIR__ . '/../../database/database_connection.php';
require_once 'C:/xampp/htdocs/IDP-AUTOMATED-ATTENDANCE/database/database_connection.php';
require_once 'C:/xampp/htdocs/IDP-AUTOMATED-ATTENDANCE/vendor/autoload.php';

//require_once __DIR__ . '/../../vendor/autoload.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Set JSON header
header('Content-Type: application/json');

try {
    // Decode JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input || empty($input['course']) || empty($input['unit']) || empty($input['date'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing required input']);
        exit;
    }

    $course = $input['course'];
    $unit = $input['unit'];
    $date = $input['date'];

    $sql = "
        SELECT s.name, s.email, a.studentRegistrationNumber, a.attendanceStatus, a.course, a.unit
        FROM tblattendance a
        JOIN tblstudents s ON a.studentRegistrationNumber = s.studentID
        WHERE a.dateMarked = :date AND a.course = :course AND a.unit = :unit
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':date' => $date,
        ':course' => $course,
        ':unit' => $unit
    ]);

    $records = $stmt->fetchAll();

    if (empty($records)) {
        echo json_encode(['success' => false, 'message' => 'No attendance records found.']);
        exit;
    }

    $sentCount = 0;
    $failed = [];

    foreach ($records as $record) {
        $email = $record['email'];
        $name = $record['name'];
        $status = $record['attendanceStatus'];

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 's221021303@studentmail.unimap.edu.my';
            $mail->Password   = 'rmhp gsku kuav cdrq'; // 🔐 consider using env variables for production
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            $mail->setFrom('s221021303@studentmail.unimap.edu.my', 'Smart Attendance System');
            $mail->addAddress($email, $name);

            $mail->isHTML(true);
            $mail->Subject = "Attendance Notification for $course - $unit";
            $mail->Body = "
                <p>Hi $name,</p>
                <p>Your attendance for <strong>$course - $unit</strong> on <strong>$date</strong> is recorded as: 
                <strong style='color:" . ($status === 'Present' ? 'green' : 'red') . "'>$status</strong>.</p>
                <p>Regards,<br>Smart Attendance System</p>
            ";

            $mail->send();
            $sentCount++;
        } catch (Exception $e) {
            $failed[] = ['email' => $email, 'error' => $mail->ErrorInfo];
        }
    }

    echo json_encode([
        'success' => true,
        'sent' => $sentCount,
        'failed' => $failed,
        'message' => "Emails sent: $sentCount"
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error',
        'error' => $e->getMessage()
    ]);
}
