<?php
// Include database connection
require_once 'db_connect.php';

// Get student ID from session
$student_id = $_SESSION['user_id'] ?? 0;

// Fetch schedule data from database
$schedule = [];
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

// Initialize schedule array with days
foreach ($days as $day) {
    $schedule[] = [
        'day' => $day,
        'courses' => []
    ];
}

// Fetch course schedule
$sql = "SELECT c.course_id, c.course_name, cs.day, cs.start_time, cs.end_time, cs.venue
        FROM courses c
        INNER JOIN course_schedule cs ON c.course_id = cs.course_id
        INNER JOIN student_courses sc ON c.course_id = sc.course_id
        WHERE sc.student_id = ?
        ORDER BY FIELD(cs.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'), cs.start_time";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $time = date('H:i', strtotime($row['start_time'])) . ' - ' . date('H:i', strtotime($row['end_time']));
    
    // Find the day index
    $dayIndex = array_search($row['day'], $days);
    
    if ($dayIndex !== false) {
        $schedule[$dayIndex]['courses'][] = [
            'id' => $row['course_id'],
            'name' => $row['course_name'],
            'time' => $time,
            'venue' => $row['venue']
        ];
    }
}
$stmt->close();
?>

<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Class Schedule</h1>

    <div class="space-y-6">
        <?php foreach ($schedule as $day): ?>
        <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
            <div class="flex flex-col space-y-1.5 p-6">
                <h3 class="text-2xl font-semibold leading-none tracking-tight"><?php echo htmlspecialchars($day['day']); ?></h3>
            </div>
            <div class="p-6 pt-0">
                <?php if (count($day['courses']) > 0): ?>
                <div class="divide-y">
                    <?php foreach ($day['courses'] as $course): ?>
                    <div class="py-3">
                        <div class="flex justify-between mb-1">
                            <span class="font-medium"><?php echo htmlspecialchars($course['id']); ?>: <?php echo htmlspecialchars($course['name']); ?></span>
                            <span><?php echo htmlspecialchars($course['time']); ?></span>
                        </div>
                        <div class="text-sm text-gray-600">
                            Venue: <?php echo htmlspecialchars($course['venue']); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p class="text-gray-500">No classes scheduled</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>