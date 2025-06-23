<?php
//require_once 'config/db.php'; // Make sure this defines $pdo

$courseCode = isset($_GET['course']) ? $_GET['course'] : '';
$unitCode = isset($_GET['unit']) ? $_GET['unit'] : '';

$coursename = $unitname = '';
if (!empty($courseCode)) {
    $stmt = $pdo->prepare("SELECT name FROM tblcourse WHERE courseCode = ?");
    $stmt->execute([$courseCode]);
    $coursename = $stmt->fetchColumn();
}
if (!empty($unitCode)) {
    $stmt = $pdo->prepare("SELECT name FROM tblunit WHERE unitCode = ?");
    $stmt->execute([$unitCode]);
    $unitname = $stmt->fetchColumn();
}

$labelFolder = $courseCode; // used for image folder download
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Lecture Dashboard</title>
    <link rel="stylesheet" href="resources/assets/css/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css" rel="stylesheet">
    <link href="resources/images/logo/attnlg.png" rel="icon">
</head>
<body>
<?php include 'includes/topbar.php'; ?>
<section class="main">
    <?php include 'includes/sidebar.php'; ?>
    <div class="main--content">

        <form class="lecture-options" id="selectForm">
            <select required name="course" id="courseSelect" onChange="updateTable()">
                <option value="" selected>Select Course</option>
                <?php
                foreach (getCourseNames() as $course) {
                    $selected = ($courseCode === $course['courseCode']) ? 'selected' : '';
                    echo "<option value='{$course['courseCode']}' $selected>{$course['name']}</option>";
                }
                ?>
            </select>

            <select required name="unit" id="unitSelect" onChange="updateTable()">
                <option value="" selected>Select Unit</option>
                <?php
                foreach (getUnitNames() as $unit) {
                    $selected = ($unitCode === $unit['unitCode']) ? 'selected' : '';
                    echo "<option value='{$unit['unitCode']}' $selected>{$unit['name']}</option>";
                }
                ?>
            </select>
        </form>

        <button class="add" onclick="exportTableToExcel('attendaceTable', '<?= $unitCode ?>_on_<?= date('Y-m-d') ?>', '<?= $coursename ?>', '<?= $unitname ?>')">
            Export Attendance As Excel
        </button>

        <a href="resources/download-images.php?label=<?php echo urlencode($courseCode); ?>" class="btn">Download Images (ZIP)</a>

        <div class="table-container">
            <div class="title">
                <h2 class="section--title">Attendance Preview</h2>
            </div>
            <div class="table attendance-table" id="attendaceTable">
                <table>
                    <thead>
                        <tr>
                            <th>Registration No</th>
                            <?php
                            $stmt = $pdo->prepare("SELECT DISTINCT dateMarked FROM tblattendance WHERE course = :course AND unit = :unit");
                            $stmt->execute([':course' => $courseCode, ':unit' => $unitCode]);
                            $dates = $stmt->fetchAll(PDO::FETCH_COLUMN);
                            foreach ($dates as $date) echo "<th>$date</th>";
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->prepare("SELECT DISTINCT studentRegistrationNumber FROM tblattendance WHERE course = :course AND unit = :unit");
                        $stmt->execute([':course' => $courseCode, ':unit' => $unitCode]);
                        $students = $stmt->fetchAll(PDO::FETCH_COLUMN);

                        foreach ($students as $regNo) {
                            echo "<tr><td>$regNo</td>";
                            foreach ($dates as $date) {
                                $stmt = $pdo->prepare("SELECT attendanceStatus FROM tblattendance WHERE studentRegistrationNumber = :reg AND dateMarked = :date AND course = :course AND unit = :unit");
                                $stmt->execute([
                                    ':reg' => $regNo,
                                    ':date' => $date,
                                    ':course' => $courseCode,
                                    ':unit' => $unitCode
                                ]);
                                $status = $stmt->fetchColumn() ?: 'Absent';
                                echo "<td>$status</td>";
                            }
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
</body>

<?php js_asset(['min/js/filesaver', 'min/js/xlsx', 'active_link']) ?>

<script>
function updateTable() {
    const course = document.getElementById('courseSelect').value;
    const unit = document.getElementById('unitSelect').value;
    if (course && unit) {
        window.location.href = `download-record?course=${encodeURIComponent(course)}&unit=${encodeURIComponent(unit)}`;
    }
}

function exportTableToExcel(tableId, filename = '', course = '', unit = '') {
    const table = document.getElementById(tableId);
    const date = new Date().toLocaleDateString();
    const headerContent = `<p><strong>Attendance for:</strong> ${course}, <strong>Unit:</strong> ${unit}, <strong>Date:</strong> ${date}</p>`;
    const headerRow = document.createElement('tr');
    const cell = headerRow.insertCell(0);
    cell.colSpan = table.rows[0].cells.length;
    cell.innerHTML = headerContent;
    table.querySelector('thead').prepend(headerRow);

    const wb = XLSX.utils.table_to_book(table, { sheet: "Attendance" });
    const wbout = XLSX.write(wb, { bookType: 'xlsx', type: 'binary' });
    const blob = new Blob([s2ab(wbout)], { type: 'application/octet-stream' });

    saveAs(blob, filename.endsWith('.xlsx') ? filename : filename + '.xlsx');
}

function s2ab(s) {
    const buf = new ArrayBuffer(s.length);
    const view = new Uint8Array(buf);
    for (let i = 0; i < s.length; i++) view[i] = s.charCodeAt(i) & 0xFF;
    return buf;
}
</script>
</html>
