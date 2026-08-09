<?php
require_once __DIR__ . '/init.php';
require_login();

$conn = getConnection();
$result = $conn->query('SELECT * FROM notices ORDER BY created_at DESC');
$notices = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $notices[] = $row;
    }
    $result->free();
}
$conn->close();

$pageTitle = 'Notices';
include __DIR__ . '/partials/header.php';
?>
<div class="card p-4">
    <h3 class="mb-3">Notice Board</h3>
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
<?php include __DIR__ . '/partials/footer.php';
