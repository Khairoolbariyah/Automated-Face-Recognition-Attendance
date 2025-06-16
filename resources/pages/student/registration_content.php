<?php
// Include database connection
require_once 'db_connect.php';

// Fetch available courses for registration
$sql = "SELECT c.course_id, c.course_name, c.credits, c.max_seats,
       (SELECT COUNT(*) FROM student_courses WHERE course_id = c.course_id) AS enrolled
       FROM courses c
       WHERE c.is_registration_open = 1
       ORDER BY c.course_id";

$result = $conn->query($sql);
$availableCourses = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $availableCourses[] = [
            'id' => $row['course_id'],
            'name' => $row['course_name'],
            'credits' => $row['credits'],
            'seats' => $row['max_seats'],
            'enrolled' => $row['enrolled']
        ];
    }
}

// Check if registration was successful
$status = $_GET['status'] ?? '';
$message = $_GET['message'] ?? '';
?>

<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Subject Registration</h1>

    <?php if ($status === 'success'): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        Course registration successful!
    </div>
    <?php elseif ($status === 'error'): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <?php echo htmlspecialchars($message); ?>
    </div>
    <?php endif; ?>

    <form action="process_registration.php" method="post" class="rounded-lg border bg-card text-card-foreground shadow-sm">
        <div class="flex flex-col space-y-1.5 p-6">
            <h3 class="text-2xl font-semibold leading-none tracking-tight">Available Courses</h3>
            <p class="text-sm text-muted-foreground">Select courses for the upcoming semester</p>
        </div>
        <div class="p-6 pt-0">
            <div class="divide-y">
                <?php foreach ($availableCourses as $course): ?>
                <div class="py-4">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <input 
                                type="checkbox" 
                                id="course-<?php echo htmlspecialchars($course['id']); ?>" 
                                name="selected_courses[]" 
                                value="<?php echo htmlspecialchars($course['id']); ?>"
                                class="mr-3 h-4 w-4"
                                <?php echo $course['enrolled'] >= $course['seats'] ? 'disabled' : ''; ?>
                            >
                            <div>
                                <label for="course-<?php echo htmlspecialchars($course['id']); ?>" class="font-medium"><?php echo htmlspecialchars($course['id']); ?>: <?php echo htmlspecialchars($course['name']); ?></label>
                                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($course['credits']); ?> Credits</p>
                            </div>
                        </div>
                        <div>
                            <span class="text-sm <?php echo $course['enrolled'] >= $course['seats'] ? 'text-red-500' : 'text-green-600'; ?>">
                                <?php echo htmlspecialchars($course['enrolled']); ?>/<?php echo htmlspecialchars($course['seats']); ?> Enrolled
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="flex items-center justify-between p-6 pt-0">
            <button type="reset" class="inline-flex items-center justify-center border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 rounded-md text-sm font-medium">
                Clear Selection
            </button>
            <button type="submit" class="inline-flex items-center justify-center bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2 rounded-md text-sm font-medium">
                Submit Registration
            </button>
        </div>
    </form>
</div>