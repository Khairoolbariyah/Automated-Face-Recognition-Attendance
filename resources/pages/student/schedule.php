<?php
// Safely include DB connection (adjust the path if needed)
require_once __DIR__ . "/../../../database/database_connection.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get student info from session
$student_id = $_SESSION['user']['id'] ?? 0;
$student_courseCode = $_SESSION['user']['courseCode'] ?? '';
$student_facultyCode = $_SESSION['user']['faculty'] ?? '';

// Fallback: don't query if courseCode is missing
if (empty($student_courseCode)) {
    echo "<p class='text-red-500 p-6'>Course code not found in session.</p>";
    return;
}

// Prepare weekly schedule structure
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Sunday'];
$schedule = [];
foreach ($days as $day) {
    $schedule[] = [
        'day' => $day,
        'units' => []
    ];
}

// Prepare query
$sql = "
    SELECT 
        su.unitCode, 
        su.name AS unit_name, 
        sch.dayOfWeek, 
        sch.startTime, 
        sch.endTime, 
        v.className
    FROM tblunit su
    JOIN tblschedule sch ON su.unitCode = sch.unitCode
    JOIN tblcourse co ON co.Id = su.courseID
    JOIN tblvenue v ON v.Id = sch.venueId
    WHERE co.courseCode = ?
    ORDER BY FIELD(sch.dayOfWeek, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Sunday'), sch.startTime
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$student_courseCode]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fill schedule
foreach ($results as $row) {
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
?>

<!-- HTML Schedule Output -->
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Weekly Schedule</h1>

    <div class="space-y-6">
        <?php foreach ($schedule as $day): ?>
            <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
                <div class="flex flex-col space-y-1.5 p-6">
                    <h3 class="text-2xl font-semibold tracking-tight"><?= htmlspecialchars($day['day']) ?></h3>
                </div>
                <div class="p-6 pt-0">
                    <?php if (count($day['units']) > 0): ?>
                        <div class="divide-y">
                            <?php foreach ($day['units'] as $unit): ?>
                                <div class="py-3">
                                    <div class="flex justify-between mb-1">
                                        <span class="font-medium">
                                            <?= htmlspecialchars($unit['code']) ?>: <?= htmlspecialchars($unit['name']) ?>
                                        </span>
                                        <span><?= htmlspecialchars($unit['time']) ?></span>
                                    </div>
                                    <div class="text-sm text-gray-600">
                                        Venue: <?= htmlspecialchars($unit['venue']) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500">No classes scheduled.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
