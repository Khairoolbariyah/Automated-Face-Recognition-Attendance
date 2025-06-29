<?php
// Include database connection
require_once 'db_connect.php';
session_start();

// Get student details from session
$student_courseCode = $_SESSION['courseCode'] ?? '';
$student_facultyCode = $_SESSION['faculty'] ?? '';
$student_id = $_SESSION['user_id'] ?? 0;

$schedule = [];
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Sunday'];

// Initialize schedule array
foreach ($days as $day) {
    $schedule[] = [
        'day' => $day,
        'units' => []
    ];
}

// Query to get the schedule
$sql = "SELECT su.unitCode, su.name AS unit_name, sch.dayOfWeek, sch.startTime, sch.endTime, v.className
        FROM tblunit su
        JOIN tblschedule sch ON su.unitCode = sch.unitCode
        JOIN tblcourse co ON co.Id = su.courseID
        JOIN tblvenue v ON v.Id = sch.venueId
        WHERE co.courseCode = ?
        ORDER BY FIELD(sch.dayOfWeek, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Sunday'), sch.startTime";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_courseCode);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $time = date('H:i', strtotime($row['startTime'])) . ' - ' . date('H:i', strtotime($row['endTime']));
    $dayIndex = array_search($row['dayOfWeek'], $days);

    if ($dayIndex !== false) {
        $schedule[$dayIndex]['units'][] = [
            'code' => $row['unitCode'],
            'name' => $row['unit_name'],
            'time' => $time,
            'venue' => $row['className']
        ];
    }
}
$stmt->close();
?>

<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Weekly Schedule</h1>

    <div class="space-y-6">
        <?php foreach ($schedule as $day): ?>
        <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
            <div class="flex flex-col space-y-1.5 p-6">
                <h3 class="text-2xl font-semibold tracking-tight"><?php echo htmlspecialchars($day['day']); ?></h3>
            </div>
            <div class="p-6 pt-0">
                <?php if (count($day['units']) > 0): ?>
                <div class="divide-y">
                    <?php foreach ($day['units'] as $unit): ?>
                    <div class="py-3">
                        <div class="flex justify-between mb-1">
                            <span class="font-medium"><?php echo htmlspecialchars($unit['code']); ?>: <?php echo htmlspecialchars($unit['name']); ?></span>
                            <span><?php echo htmlspecialchars($unit['time']); ?></span>
                        </div>
                        <div class="text-sm text-gray-600">
                            Venue: <?php echo htmlspecialchars($unit['venue']); ?>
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
