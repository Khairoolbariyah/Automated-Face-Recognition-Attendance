    <?php
    require_once __DIR__ . "/../../../database/database_connection.php";
    require_once __DIR__ . "/../../../resources/lib/php_functions.php";

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $session = $_POST['session_name'];
        $program_id = $_POST['course_id'];
        $course_code = $_POST['unit_code'];
        $course_name = $_POST['unit_name'];

        if (!empty($_POST['lecture_title'])) {
            $titles = $_POST['lecture_title'];
            $lecturers = $_POST['lecturer_name'];
            $venues = $_POST['lecture_venue'];
            $dates = $_POST['lecture_date'];
            $startTimes = $_POST['start_time'];
            $endTimes = $_POST['end_time'];

            $unitExists = $pdo->prepare("SELECT 1 FROM tblunit WHERE unitCode = ?");//add
            $unitExists->execute([$course_code]);
            if ($unitExists->rowCount() === 0) {
                $insertUnit = $pdo->prepare("INSERT INTO tblunit (name, unitCode, courseID, dateCreated) VALUES (?, ?, ?, ?)");
                $insertUnit->execute([$course_name, $course_code, $program_id, date("Y-m-d")]);
            }


            $stmt = $pdo->prepare("INSERT INTO tblcourseregistration 
                (session_name, course_id, unit_code, unit_name, lecture_title, lecturer_name, lecture_venue, lecture_date, start_time, end_time) 
                VALUES (:session_name, :course_id, :unit_code, :unit_name, :lecture_title, :lecturer_name, :lecture_venue, :lecture_date, :start_time, :end_time)");

            $success = true;

            for ($i = 0; $i < count($titles); $i++) {
                $stmt->execute([
                    ':session_name'   => $session,
                    ':course_id'      => $program_id,
                    ':unit_code'      => $course_code,
                    ':unit_name'      => $course_name,
                    ':lecture_title'  => $titles[$i],
                    ':lecturer_name'  => $lecturers[$i],
                    ':lecture_venue'  => $venues[$i],
                    ':lecture_date'   => $dates[$i],
                    ':start_time'     => $startTimes[$i],
                    ':end_time'       => $endTimes[$i]
                ]);

                $dayOfWeek = date("l", strtotime($dates[$i]));

                $lecturerIdStmt = $pdo->prepare("SELECT Id FROM tbllecture WHERE CONCAT(firstName, ' ', lastName) = :name");
                $lecturerIdStmt->execute([':name' => $lecturers[$i]]);
                $lecturerId = $lecturerIdStmt->fetchColumn();

                $venueIdStmt = $pdo->prepare("SELECT Id FROM tblvenue WHERE className = :venue");
                $venueIdStmt->execute([':venue' => $venues[$i]]);
                $venueId = $venueIdStmt->fetchColumn();

                if ($lecturerId && $venueId) {
                    $scheduleStmt = $pdo->prepare("INSERT INTO tblschedule (unitCode, venueId, dayOfWeek, date, startTime, endTime, lecturerId) 
                                                VALUES (:unitCode, :venueId, :dayOfWeek, :date, :startTime, :endTime, :lecturerId)");
                    $scheduleStmt->execute([
                        ':unitCode'   => $course_code,
                        ':venueId'    => $venueId,
                        ':dayOfWeek'  => $dayOfWeek,
                        ':date'       => $dates[$i],
                        ':startTime'  => $startTimes[$i],
                        ':endTime'    => $endTimes[$i],
                        ':lecturerId' => $lecturerId
                    ]);
                } else {
                    $success = false;
                }
            }


            echo "<script>alert('" . ($success ? "Registration and schedule saved successfully." : "Some schedule entries failed.") . "');</script>";
        } else {
            echo "<script>alert('Please add at least one lecture.');</script>";
        }
    }

    $lecturerOptions = '';
    $lecturers = $pdo->query("SELECT Id, firstName, lastName FROM tbllecture")->fetchAll();
    foreach ($lecturers as $row) {
        $fullName = $row["firstName"] . ' ' . $row["lastName"];
        $lecturerOptions .= "<option value='$fullName'>$fullName</option>";
    }

    $venueOptions = '';
    $venues = $pdo->query("SELECT className FROM tblvenue")->fetchAll();
    foreach ($venues as $row) {
        $venueOptions .= "<option value='{$row["className"]}'>{$row["className"]}</option>";
    }
    ?>


    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Course Registration</title>
        <link rel="stylesheet" href="resources/assets/css/styles.css">
        <style>
            body { font-family: Arial; background: #f2f2f2; padding: 20px; }
            .container { background: #fff; padding: 20px; max-width: 600px; margin: auto; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
            .form-group { margin-bottom: 15px; }
            label { font-weight: bold; display: block; margin-bottom: 5px; }
            input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
            button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
            button:hover { background: #0056b3; }
            hr { margin: 20px 0; }
        </style>
    </head>
    <body>

    <?php include 'includes/topbar.php'; ?>
    <section class="main">
    <?php include 'includes/sidebar.php'; ?>

    <div class="container">
        <h2>Course Registration</h2>
        <form method="post">
            <!-- Static Fields -->
            <div class="form-group">
                <label>Session</label>
                <select name="session_name" required>
                    <option value="">Select Session</option>
                    <?php
                    for ($year = 2025; $year <= 2035; $year++) {
                        $next = $year + 1;
                        echo "<option value='$year/$next Sem 1'>$year/$next Sem 1</option>";
                        echo "<option value='$year/$next Sem 2'>$year/$next Sem 2</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group"><label>Course ID</label></div>
            <select name="course_id" required>
                <option value="">Select Course</option>
                <?php
                $courses = $pdo->query("SELECT Id, name FROM tblcourse")->fetchAll();
                foreach ($courses as $course) {
                    echo "<option value='{$course["Id"]}'>{$course["name"]}</option>";
                }
                ?>
            </select>

            <div class="form-group"><label>Unit Code</label>
                <input type="text" name="unit_code" placeholder="Unit Code" required>
            </div>

            <div class="form-group"><label>Unit Name</label>
                <input type="text" name="unit_name" placeholder="Unit Name" required>
            </div>

            <!-- Dynamic Lecture Section -->
            <div id="lecture-section">
                <h3>Lecture Details</h3>
                <button type="button" onclick="addLecture()">Add Lecture</button>
            </div>

            <br><button type="submit">Save Registration</button>
        </form>
    </div>

    <script>
    function addLecture() {
        const container = document.createElement("div");
        container.classList.add("lecture-entry");

        container.innerHTML = `
            <div class="form-group">
                <label>Lecture Title</label>
                <input type="text" name="lecture_title[]" required>
            </div>
            <div class="form-group">
                <label>Lecturer Name</label>
                <select name="lecturer_name[]" required>
                    <option value="">Select Lecturer</option>
                    <?= $lecturerOptions ?>
                </select>
            </div>
            <div class="form-group">
                <label>Lecture Venue</label>
                <select name="lecture_venue[]" required>
                    <option value="">Select Venue</option>
                    <?= $venueOptions ?>
                </select>
            </div>
            <div class="form-group">
                <label>Lecture Date</label>
                <input type="date" name="lecture_date[]" required>
            </div>
            <div class="form-group">
                <label>Start Time</label>
                <input type="time" name="start_time[]" required>
            </div>
            <div class="form-group">
                <label>End Time</label>
                <input type="time" name="end_time[]" required>
            </div>
            <button type="button" onclick="this.parentElement.remove()">Remove</button>
            <hr>
        `;
        document.getElementById("lecture-section").appendChild(container);
    }
    </script>

    </body>
    </html>
