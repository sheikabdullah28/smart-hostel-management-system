<?php
require_once __DIR__ . '/init.php';
require_login();

$conn = getConnection();
$stmt = $conn->prepare('SELECT * FROM students WHERE id = ?');
$stmt->bind_param('i', $_SESSION['student_id']);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

$stmt = $conn->prepare('SELECT COUNT(*) AS count FROM rooms WHERE status = ?');
$status = 'Available';
$stmt->bind_param('s', $status);
$stmt->execute();
$availableRooms = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare('SELECT COUNT(*) AS count FROM complaints WHERE student_id = ?');
$stmt->bind_param('i', $_SESSION['student_id']);
$stmt->execute();
$complaintsCount = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare('SELECT title, message FROM notices ORDER BY created_at DESC LIMIT 5');
$stmt->execute();
$notices = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

$pageTitle = 'Dashboard';
include __DIR__ . '/partials/header.php';
?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-4">
            <h5>Welcome</h5>
            <p class="mb-0"><?php echo htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <h5>Available Rooms</h5>
            <p class="display-6"><?php echo $availableRooms; ?></p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <h5>Open Complaints</h5>
            <p class="display-6"><?php echo $complaintsCount; ?></p>
        </div>
    </div>
</div>
<div class="row g-4 mt-2">
    <div class="col-lg-6">
        <div class="card p-4">
            <h5>Recent Notices</h5>
            <ul>
                <?php foreach ($notices as $notice): ?>
                    <li><strong><?php echo htmlspecialchars($notice['title'], ENT_QUOTES, 'UTF-8'); ?></strong> - <?php echo htmlspecialchars($notice['message'], ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-4">
            <h5>Quick Links</h5>
            <a class="d-block mb-2" href="rooms.php">View Rooms</a>
            <a class="d-block mb-2" href="complaints.php">Raise Complaint</a>
            <a class="d-block mb-2" href="visitors.php">Visitor Entry</a>
            <a class="d-block mb-2" href="fees.php">Fee Status</a>
            <a class="d-block mb-2" href="my_room.php">My Room</a>
            <a class="d-block mb-2" href="settings.php">Settings</a>
            <a class="d-block" href="notices.php">Notice Board</a>
        </div>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php';
