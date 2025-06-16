<?php
// Include database connection
require_once 'db_connect.php'; //change database name here

// Get student ID from session
$student_id = $_SESSION['user_id'] ?? 0;

// Fetch courses from database
$courses = [];
$sql = "SELECT c.course_id, c.course_name
        FROM courses c
        INNER JOIN student_courses sc ON c.course_id = sc.course_id
        WHERE sc.student_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $courses[] = [
        'id' => $row['course_id'],
        'name' => $row['course_name'],
    ];
}
$stmt->close();

// Get student name from session
$studentName = $_SESSION['name'] ?? "John Smith";
?>

<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Welcome, <?php echo htmlspecialchars($studentName); ?></h1>
    
    <div class="rounded-lg border bg-card shadow-sm">
        <div class="flex flex-col space-y-1.5 p-6">
            <h3 class="text-2xl font-semibold leading-none tracking-tight">Current Courses</h3>
            <p class="text-sm text-muted-foreground">Courses you are enrolled in this semester</p>
        </div>
        <div class="p-6 pt-0">
            <div class="divide-y">
                <?php if (count($courses) > 0): ?>
                    <?php foreach ($courses as $course): ?>
                    <div class="py-3 flex justify-between">
                        <div>
                            <p class="font-medium"><?php echo htmlspecialchars($course['id']); ?>: <?php echo htmlspecialchars($course['name']); ?></p>
                        </div>
                        <div>
                            <p><?php echo htmlspecialchars($course['credits']); ?> Credits</p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="py-3">
                        <p class="text-gray-500">No courses currently registered</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="flex items-center p-6 pt-0">
            <button class="inline-flex items-center justify-center border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 rounded-md text-sm font-medium">
                View Course Materials
            </button>
        </div>
    </div>
</div>