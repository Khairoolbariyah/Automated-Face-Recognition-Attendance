<?php
session_start();
require_once 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get selected courses
    $selectedCourses = $_POST['selected_courses'] ?? [];
    
    if (count($selectedCourses) > 0) {
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Delete previous pending registrations
            $sql = "DELETE FROM student_courses 
                    WHERE student_id = ? AND status = 'pending'";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $student_id);
            $stmt->execute();
            
            // Insert new course registrations
            $sql = "INSERT INTO student_courses (student_id, course_id, registration_date, status) 
                    VALUES (?, ?, NOW(), 'pending')";
            $stmt = $conn->prepare($sql);
            
            $successful = true;
            $errorMessage = '';
            
            foreach ($selectedCourses as $course_id) {
                // Check if the course has available seats
                $checkSql = "SELECT c.max_seats, 
                           (SELECT COUNT(*) FROM student_courses WHERE course_id = ? AND status IN ('enrolled', 'pending')) AS enrolled
                           FROM courses c WHERE c.course_id = ?";
                $checkStmt = $conn->prepare($checkSql);
                $checkStmt->bind_param("ss", $course_id, $course_id);
                $checkStmt->execute();
                $checkResult = $checkStmt->get_result();
                $courseData = $checkResult->fetch_assoc();
                
                if ($courseData && $courseData['enrolled'] < $courseData['max_seats']) {
                    // Course has available seats
                    $stmt->bind_param("is", $student_id, $course_id);
                    if (!$stmt->execute()) {
                        $successful = false;
                        $errorMessage = "Error registering for course: " . $conn->error;
                        break;
                    }
                } else {
                    $successful = false;
                    $errorMessage = "Course $course_id is full. Please select another course.";
                    break;
                }
                
                $checkStmt->close();
            }
            
            if ($successful) {
                // Commit transaction
                $conn->commit();
                // Successful registration
                header("Location: index.php?page=registration&status=success");
                exit();
            } else {
                // Rollback transaction
                $conn->rollback();
                header("Location: index.php?page=registration&status=error&message=" . urlencode($errorMessage));
                exit();
            }
            
        } catch (Exception $e) {
            // Rollback transaction on exception
            $conn->rollback();
            header("Location: index.php?page=registration&status=error&message=" . urlencode("An error occurred: " . $e->getMessage()));
            exit();
        }
        
    } else {
        // No courses selected
        header("Location: index.php?page=registration&status=error&message=" . urlencode("No courses selected"));
        exit();
    }
} else {
    // If not POST request, redirect to registration page
    header("Location: index.php?page=registration");
    exit();
}
?>