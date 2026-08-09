<?php
require_once __DIR__ . '/../init.php';
require_admin();

$conn = getConnection();
$result = $conn->query('SELECT c.*, s.full_name AS student_name FROM complaints c JOIN students s ON c.student_id = s.id ORDER BY c.created_at DESC');
$complaints = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $complaints[] = $row;
    }
    $result->free();
}
$conn->close();

$pageTitle = 'Admin Complaints';
include __DIR__ . '/../partials/header.php';
?>
<div class="card p-4">
    <h3 class="mb-3">Complaints</h3>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead><tr><th>Student</th><th>Title</th><th>Description</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
                <?php foreach ($complaints as $complaint): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($complaint['student_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($complaint['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($complaint['description'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($complaint['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($complaint['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../partials/footer.php';
