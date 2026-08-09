<?php
require_once __DIR__ . '/../init.php';
require_admin();

$conn = getConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($title && $message) {
        $stmt = $conn->prepare('INSERT INTO notices (title, message) VALUES (?, ?)');
        $stmt->bind_param('ss', $title, $message);
        $stmt->execute();
        $stmt->close();
        flash('success', 'Notice published');
        header('Location: admin/notices.php');
        exit;
    }
}

$result = $conn->query('SELECT * FROM notices ORDER BY created_at DESC');
$notices = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $notices[] = $row;
    }
    $result->free();
}
$conn->close();

$pageTitle = 'Admin Notices';
include __DIR__ . '/../partials/header.php';
?>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card p-4">
            <h3>Add Notice</h3>
            <?php show_flash(); ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea class="form-control" name="message" rows="4" required></textarea>
                </div>
                <button class="btn btn-primary">Publish</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-4">
            <h3>Existing Notices</h3>
            <ul class="list-group">
                <?php foreach ($notices as $notice): ?>
                    <li class="list-group-item">
                        <strong><?php echo htmlspecialchars($notice['title'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        <p class="mb-1"><?php echo htmlspecialchars($notice['message'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <small><?php echo htmlspecialchars($notice['created_at'], ENT_QUOTES, 'UTF-8'); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../partials/footer.php';
