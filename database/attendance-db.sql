<?php
require_once "../../lib/php_functions.php";
require_once "../../../database/database_connection.php";

$response = array();

if (isset($_POST['lecturerID'], $_POST['courseID'], $_POST['unitID'], $_POST['venueID'])) {
    $lecturerID = $_POST['lecturerID'];
    $courseID = $_POST['courseID'];
    $unitID = $_POST['unitID'];
    $venueID = $_POST['venueID'];

    try {
        $sql = "
            SELECT s.registrationNumber
            FROM tblstudents s
            INNER JOIN tblunit u ON s.courseCode = (
                SELECT courseCode FROM tblcourse WHERE Id = u.courseID
            )
            WHERE u.unitCode = :unitID
              AND u.lecturerID = :lecturerID
              AND s.courseCode = :courseID
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':lecturerID' => $lecturerID,
            ':unitID' => $unitID,
            ':courseID' => $courseID
        ]);

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($result) {
            $registrationNumbers = array_column($result, 'registrationNumber');

            $response['status'] = 'success';
            $response['data'] = $registrationNumbers;

            // Pass to table view
            $students = $registrationNumbers;
            ob_start();
            include './studentTable.php';  // studentTable should expect $students
            $response['html'] = ob_get_clean();
        } else {
            $response['status'] = 'error';
            $response['message'] = 'No students found for the selected lecturer and unit.';
        }
    } catch (PDOException $e) {
        $response['status'] = 'error';
        $response['message'] = 'DB error: ' . $e->getMessage();
    }

} else {
    $response['status'] = 'error';
    $response['message'] = 'Missing required POST parameters.';
}

header('Content-Type: application/json');
echo json_encode($response);
