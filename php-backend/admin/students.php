<?php
require_once __DIR__ . '/../init.php';
require_admin();

$conn = getConnection();
$result = $conn->query('SELECT * FROM students ORDER BY created_at DESC');
$students = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    $result->free();
}
$conn->close();

$pageTitle = 'Admin Students';
include __DIR__ . '/../partials/header.php';
?>
<div class="card p-4">
    <h3 class="mb-3">Students</h3>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Department</th></tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($student['phone'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($student['course'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($student['department'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../partials/footer.php';
