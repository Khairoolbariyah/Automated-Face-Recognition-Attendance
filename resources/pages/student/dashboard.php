<?php
require_once 'database_connection.php';
$student_id = $_SESSION['user']['id'] ?? 0;
$studentName = $_SESSION['user']['name'] ?? "Student";


$sql = "
  SELECT u.unitCode, u.name AS unit_name
  FROM tblunit AS u
  INNER JOIN student_units AS su ON u.unitCode = su.unit_code
  WHERE su.student_id = ?
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$student_id]);
$units = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="p-6">
  <h1 class="text-2xl font-bold mb-6">Welcome, <?= htmlspecialchars($studentName) ?></h1>
  <div class="rounded-lg border bg-card shadow-sm">
    <div class="p-6">
      <h3 class="text-xl font-semibold mb-2">Registered Units</h3>
      <?php if ($units): ?>
        <ul class="list-disc pl-5">
          <?php foreach ($units as $unit): ?>
            <li><?= htmlspecialchars($unit['unitCode']) ?> – <?= htmlspecialchars($unit['unit_name']) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="text-gray-500">No units registered yet.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
