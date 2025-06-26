<?php
require_once __DIR__ . "/../../../database/database_connection.php";

$status = $_GET['status'] ?? '';
$message = $_GET['message'] ?? '';

$courses = $pdo->query("SELECT Id, name FROM tblcourse ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="p-6">
  <h1 class="text-2xl font-bold mb-6">Unit Registration</h1>

  <?php if ($status === 'success'): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
      Registered successfully!
    </div>
  <?php elseif ($status === 'error'): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <form id="regForm" action="processreg.php" method="post">
    <label class="block mb-2 font-medium">Select Course</label>
    <select name="course_id" id="course_id" class="w-full border rounded px-3 py-2" required>
      <option value="">-- Select Course --</option>
      <?php foreach ($courses as $course): ?>
        <option value="<?= $course['Id'] ?>"><?= htmlspecialchars($course['name']) ?></option>
      <?php endforeach; ?>
    </select>

    <div id="units-container" class="mt-4 hidden"></div>

    <button type="submit" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded">Register</button>
  </form>
</div>

<script>
document.getElementById('course_id').addEventListener('change', function() {
  const courseId = this.value;
  const container = document.getElementById('units-container');
  container.innerHTML = '';
  container.classList.toggle('hidden', !courseId);

  if (courseId) {
    fetch(`fetch.php?course_id=${courseId}`)
      .then(res => res.json())
      .then(units => {
        if (units.length === 0) {
          container.innerHTML = '<p class="text-gray-500">No units available for this course.</p>';
          return;
        }
        container.innerHTML = units.map(u => `
          <label class="block mb-2">
            <input type="checkbox" name="unit_codes[]" value="${u.unitCode}" class="mr-2"> ${u.unitCode} – ${u.name}
          </label>
        `).join('');
      });
  }
});

// Optional: prevent submit if no unit selected
document.getElementById('regForm').addEventListener('submit', function(e) {
  const checked = document.querySelectorAll('input[name="unit_codes[]"]:checked');
  if (checked.length === 0) {
    e.preventDefault();
    alert("Please select at least one unit before submitting.");
  }
});
</script>
