<?php
require_once __DIR__ . '/init.php';
require_login();

$conn = getConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($title && $description) {
        $stmt = $conn->prepare('INSERT INTO complaints (student_id, title, description) VALUES (?, ?, ?)');
        $stmt->bind_param('iss', $_SESSION['student_id'], $title, $description);
        $stmt->execute();
        $stmt->close();
        flash('success', 'Complaint submitted');
        header('Location: complaints.php');
        exit;
    }
}

$stmt = $conn->prepare('SELECT * FROM complaints WHERE student_id = ? ORDER BY created_at DESC');
$stmt->bind_param('i', $_SESSION['student_id']);
$stmt->execute();
$result = $stmt->get_result();
$complaints = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

$pageTitle = 'Complaints';
include __DIR__ . '/partials/header.php';
?>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card p-4">
            <h3>Raise Complaint</h3>
            <?php show_flash(); ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>
                <button class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-4">
            <h3>Your Complaints</h3>
            <ul class="list-group">
                <?php foreach ($complaints as $complaint): ?>
                    <li class="list-group-item">
                        <strong><?php echo htmlspecialchars($complaint['title'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        <p class="mb-1"><?php echo htmlspecialchars($complaint['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <small>Status: <?php echo htmlspecialchars($complaint['status'], ENT_QUOTES, 'UTF-8'); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php';
