<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/IDP-AUTOMATED-ATTENDANCE/database/database_connection.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/IDP-AUTOMATED-ATTENDANCE/resources/lib/php_functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lecturerId = user()->id ?? null;
if (!$lecturerId) {
    exit("Unauthorized access.");
}

$stmt = $pdo->prepare("SELECT * FROM tbllecture WHERE Id = ?");
$stmt->execute([$lecturerId]);
$lecturer = $stmt->fetch(PDO::FETCH_ASSOC);

// Tetapkan gambar profil
$profileFolder = 'resources/uploads/profile/';
$profileImageName = $lecturer['profileImage'] ?? '';
$profileImagePath = $profileFolder . $profileImageName;
$fullPath = $_SERVER['DOCUMENT_ROOT'] . '/IDP-AUTOMATED-ATTENDANCE/' . $profileImagePath;

$profileImage = (!empty($profileImageName) && file_exists($fullPath))
    ? $profileImagePath
    : 'resources/images/user.png';
?>

<section class="header">
    <div class="logo">
        <i class="ri-menu-line icon icon-0 menu"></i>
        <h2>Attendance M<span>s</span></h2>
    </div>
    <div class="search--notification--profile">
        <div id="searchInput" class="search">
            <input type="text" id="searchText" placeholder="Search .....">
            <button onclick="searchItems()"><i class="ri-search-2-line"></i></button>
        </div>
        <div class="notification--profile">
            <div class="picon lock">@ <?php echo user()->name ?></div>
            <div class="picon profile" style="cursor:pointer;">
                <img src="<?php echo $profileImage ?>" alt="Profile" style="width: 40px; height: 40px; border-radius: 50%;" onclick="openProfileModal()">
            </div>
        </div>
    </div>
</section>

<!-- Popup Profile Modal -->
<div id="profileModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" onclick="closeProfileModal()">&times;</span>
    <h3>Profil Pensyarah</h3>
    <form id="profileForm" enctype="multipart/form-data">
      <label>Nama:</label>
      <input type="text" value="<?php echo $lecturer['firstName'] . ' ' . $lecturer['lastName'] ?>" readonly>

      <label>Email:</label>
      <input type="email" value="<?php echo $lecturer['emailAddress'] ?>" readonly>

      <label>No Telefon:</label>
      <input type="text" id="userPhone" value="<?php echo $lecturer['phoneNo'] ?>" readonly>

      <label>Kata Laluan Baru:</label>
      <input type="password" id="userPassword" placeholder="(Opsyen jika ingin tukar)" readonly>

      <label>Gambar Profil:</label>
      <input type="file" id="userImage" name="userImage" accept="image/*" style="display:none;" disabled>

      <button type="button" onclick="enableEdit()">Edit</button>
      <button type="submit" id="saveBtn" style="display:none;">Simpan</button>
    </form>
  </div>
</div>

<script>
    function searchItems() {
        var input = document.getElementById('searchText').value.toLowerCase();
        var rows = document.querySelectorAll('table tr');
        rows.forEach(function(row) {
            var cells = row.querySelectorAll('td');
            var found = false;
            cells.forEach(function(cell) {
                if (cell.innerText.toLowerCase().includes(input)) {
                    found = true;
                }
            });
            row.style.display = found ? '' : 'none';
        });
    }

    function openProfileModal() {
        document.getElementById('profileModal').style.display = 'block';
    }

    function closeProfileModal() {
        document.getElementById('profileModal').style.display = 'none';
    }

    function enableEdit() {
        document.getElementById('userPhone').readOnly = false;
        document.getElementById('userPassword').readOnly = false;
        document.getElementById('userImage').style.display = 'block';
        document.getElementById('userImage').disabled = false;
        document.getElementById('saveBtn').style.display = 'inline-block';
    }

    document.getElementById('profileForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData();
        formData.append('phoneNo', document.getElementById('userPhone').value);
        formData.append('password', document.getElementById('userPassword').value);
        formData.append('profileImage', document.getElementById('userImage').files[0]);

        fetch('resources/pages/lecture/update_profile.php', {
    method: 'POST',
    body: formData
})

        .then(res => res.json())
        .then(data => {
            alert(data.message);
            closeProfileModal();
            location.reload();
        })
        .catch(err => {
            console.error('Fetch error:', err);
            alert('Ralat semasa hantar data.');
        });
    });
</script>

<style>
.modal {
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.5);
  display: flex;
  justify-content: center;
  align-items: center;
}
.modal-content {
  background: white;
  padding: 20px;
  border-radius: 10px;
  width: 400px;
}
</style>
