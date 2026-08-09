<?php
require_once __DIR__ . '/../init.php';
require_admin();

$conn = getConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id'] ?? 0);
    $room_id = intval($_POST['room_id'] ?? 0);
    if ($student_id > 0 && $room_id > 0) {
        $stmt = $conn->prepare('INSERT INTO room_allocations (student_id, room_id) VALUES (?, ?)');
        $stmt->bind_param('ii', $student_id, $room_id);
        $stmt->execute();
        $stmt->close();

        $stmt = $conn->prepare('UPDATE rooms SET occupied = occupied + 1, status = CASE WHEN occupied + 1 >= capacity THEN ? ELSE ? END WHERE id = ?');
        $occupiedStatus = 'Occupied';
        $availableStatus = 'Available';
        $stmt->bind_param('ssi', $occupiedStatus, $availableStatus, $room_id);
        $stmt->execute();
        $stmt->close();
        flash('success', 'Room allocated');
        header('Location: admin/rooms.php');
        exit;
    }
}
$rooms = [];
$students = [];
$result = $conn->query('SELECT * FROM rooms ORDER BY id DESC');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $rooms[] = $row;
    }
    $result->free();
}
$result = $conn->query('SELECT id, full_name FROM students ORDER BY created_at DESC');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    $result->free();
}
$conn->close();

$pageTitle = 'Admin Rooms';
include __DIR__ . '/../partials/header.php';
?>
<div class="card p-4">
    <h3 class="mb-3">Rooms</h3>
    <?php show_flash(); ?>
    <div class="table-responsive mb-3">
        <table class="table table-bordered">
            <thead><tr><th>#</th><th>Room</th><th>Type</th><th>Capacity</th><th>Occupied</th><th>Rent</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($rooms as $room): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($room['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($room['room_number'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($room['room_type'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($room['capacity'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($room['occupied'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($room['rent'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($room['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <h5>Allocate Room</h5>
    <form method="post" class="row g-3">
        <div class="col-md-4">
            <select name="student_id" class="form-select" required>
                <option value="">Select Student</option>
                <?php foreach ($students as $student): ?>
                    <option value="<?php echo htmlspecialchars($student['id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <select name="room_id" class="form-select" required>
                <option value="">Select Room</option>
                <?php foreach ($rooms as $room): ?>
                    <option value="<?php echo htmlspecialchars($room['id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($room['room_number'], ENT_QUOTES, 'UTF-8'); ?> (<?php echo htmlspecialchars($room['status'], ENT_QUOTES, 'UTF-8'); ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary">Allocate Room</button>
        </div>
    </form>
</div>
<?php include __DIR__ . '/../partials/footer.php';
