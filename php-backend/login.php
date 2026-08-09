<?php
require_once __DIR__ . '/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? 'customer';
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $conn = getConnection();
    if (defined('USE_SQLITE') && USE_SQLITE) {
        if ($role === 'admin') {
            $stmt = $conn->prepare('SELECT id, username, full_name FROM admin WHERE username = ? AND password = ?');
            $stmt->bindValue(1, $username, SQLITE3_TEXT);
            $stmt->bindValue(2, $password, SQLITE3_TEXT);
        } else {
            if (ctype_digit($username)) {
                $stmt = $conn->prepare('SELECT id, full_name FROM students WHERE id = ? AND password = ?');
                $stmt->bindValue(1, intval($username), SQLITE3_INTEGER);
            } else {
                $stmt = $conn->prepare('SELECT id, full_name FROM students WHERE email = ? AND password = ?');
                $stmt->bindValue(1, $username, SQLITE3_TEXT);
            }
            $stmt->bindValue(2, $password, SQLITE3_TEXT);
        }
        $result = $stmt->execute();
        $user = $result ? $result->fetchArray(SQLITE3_ASSOC) : false;
        $stmt->close();
        $conn->close();
    } else {
        if ($role === 'admin') {
            $stmt = $conn->prepare('SELECT id, username, full_name FROM admin WHERE username = ? AND password = ?');
            $stmt->bind_param('ss', $username, $password);
        } else {
            if (ctype_digit($username)) {
                $stmt = $conn->prepare('SELECT id, full_name FROM students WHERE id = ? AND password = ?');
                $stmt->bind_param('is', $username, $password);
            } else {
                $stmt = $conn->prepare('SELECT id, full_name FROM students WHERE email = ? AND password = ?');
                $stmt->bind_param('ss', $username, $password);
            }
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        $conn->close();
    }

    if ($user) {
        if ($role === 'admin') {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['full_name'];
            header('Location: admin.php');
            exit;
        }

        $_SESSION['student_id'] = $user['id'];
        $_SESSION['student_name'] = $user['full_name'];
        header('Location: dashboard.php');
        exit;
    }

    flash('danger', 'Invalid credentials');
}

$pageTitle = 'Login';
include __DIR__ . '/partials/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h3 class="mb-3">Login</h3>
            <?php show_flash(); ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select class="form-select" name="role">
                        <option value="customer">Customer</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username / Email</label>
                    <input type="text" class="form-control" name="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <button class="btn btn-primary">Login</button>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php';
