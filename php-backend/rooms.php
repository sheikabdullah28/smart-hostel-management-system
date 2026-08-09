<?php
require_once __DIR__ . '/init.php';
require_login();

$conn = getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_id = intval($_POST['room_id'] ?? 0);
    if ($room_id > 0) {
        $stmt = $conn->prepare('INSERT INTO room_allocations (student_id, room_id) VALUES (?, ?)');
        $stmt->bind_param('ii', $_SESSION['student_id'], $room_id);
        $stmt->execute();
        $stmt->close();

        $stmt = $conn->prepare('UPDATE rooms SET occupied = occupied + 1, status = CASE WHEN occupied + 1 >= capacity THEN ? ELSE ? END WHERE id = ?');
        $occupiedStatus = 'Occupied';
        $availableStatus = 'Available';
        $stmt->bind_param('ssi', $occupiedStatus, $availableStatus, $room_id);
        $stmt->execute();
        $stmt->close();

        flash('success', 'Room application submitted');
        header('Location: rooms.php');
        exit;
    }
}

$result = $conn->query('SELECT * FROM rooms ORDER BY id ASC');
$rooms = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $rooms[] = $row;
    }
    $result->free();
}
$conn->close();

$pageTitle = 'Rooms';
include __DIR__ . '/partials/header.php';
?>
<div class="card p-4">
    <h3 class="mb-3">Rooms</h3>
    <?php show_flash(); ?>
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Room Number</th>
                    <th>Type</th>
                    <th>Capacity</th>
                    <th>Occupied</th>
                    <th>Rent</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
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
                        <td>
                            <?php if ($room['status'] === 'Available'): ?>
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="room_id" value="<?php echo htmlspecialchars($room['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <button class="btn btn-sm btn-primary">Apply</button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted">Not available</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php';
