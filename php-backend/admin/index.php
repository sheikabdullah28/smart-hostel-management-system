<?php
require_once __DIR__ . '/../init.php';
require_admin();

$conn = getConnection();
$studentsCount = $conn->query('SELECT COUNT(*) AS count FROM students')->fetch_assoc()['count'];
$roomsCount = $conn->query('SELECT COUNT(*) AS count FROM rooms')->fetch_assoc()['count'];
$complaintsCount = $conn->query('SELECT COUNT(*) AS count FROM complaints')->fetch_assoc()['count'];
$noticesCount = $conn->query('SELECT COUNT(*) AS count FROM notices')->fetch_assoc()['count'];
$conn->close();

$pageTitle = 'Admin Dashboard';
include __DIR__ . '/../partials/header.php';
?>
<div class="row g-4">
    <div class="col-md-3"><div class="card p-4"><h5>Students</h5><p class="display-6"><?php echo $studentsCount; ?></p></div></div>
    <div class="col-md-3"><div class="card p-4"><h5>Rooms</h5><p class="display-6"><?php echo $roomsCount; ?></p></div></div>
    <div class="col-md-3"><div class="card p-4"><h5>Complaints</h5><p class="display-6"><?php echo $complaintsCount; ?></p></div></div>
    <div class="col-md-3"><div class="card p-4"><h5>Notices</h5><p class="display-6"><?php echo $noticesCount; ?></p></div></div>
</div>
<div class="mt-4">
    <a class="btn btn-primary me-2" href="students.php">Students</a>
    <a class="btn btn-primary me-2" href="rooms.php">Rooms</a>
    <a class="btn btn-primary me-2" href="complaints.php">Complaints</a>
    <a class="btn btn-primary" href="notices.php">Notices</a>
</div>
<?php include __DIR__ . '/../partials/footer.php';
