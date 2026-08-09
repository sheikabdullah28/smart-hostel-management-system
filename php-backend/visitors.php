<?php
require_once __DIR__ . '/init.php';
require_login();

$conn = getConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $visitor_name = trim($_POST['visitor_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $purpose = trim($_POST['purpose'] ?? '');
    $visit_date = trim($_POST['visit_date'] ?? '');
    if ($visitor_name && $visit_date) {
        $stmt = $conn->prepare('INSERT INTO visitors (student_id, visitor_name, phone, purpose, visit_date) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('issss', $_SESSION['student_id'], $visitor_name, $phone, $purpose, $visit_date);
        $stmt->execute();
        $stmt->close();
        flash('success', 'Visitor entry recorded');
        header('Location: visitors.php');
        exit;
    }
}

$stmt = $conn->prepare('SELECT * FROM visitors WHERE student_id = ? ORDER BY created_at DESC');
$stmt->bind_param('i', $_SESSION['student_id']);
$stmt->execute();
$result = $stmt->get_result();
$visitors = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

$pageTitle = 'Visitors';
include __DIR__ . '/partials/header.php';
?>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card p-4">
            <h3>Visitor Entry</h3>
            <?php show_flash(); ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Visitor Name</label>
                    <input type="text" name="visitor_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Purpose</label>
                    <input type="text" name="purpose" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Visit Date</label>
                    <input type="date" name="visit_date" class="form-control" required>
                </div>
                <button class="btn btn-primary">Save Visitor</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-4">
            <h3>Visitor History</h3>
            <ul class="list-group">
                <?php foreach ($visitors as $visitor): ?>
                    <li class="list-group-item">
                        <strong><?php echo htmlspecialchars($visitor['visitor_name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        <div><?php echo htmlspecialchars($visitor['purpose'], ENT_QUOTES, 'UTF-8'); ?> on <?php echo htmlspecialchars($visitor['visit_date'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php';
