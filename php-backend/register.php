<?php
require_once __DIR__ . '/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $gender = trim($_POST['gender'] ?? '');

    $conn = getConnection();
    if (defined('USE_SQLITE') && USE_SQLITE) {
        $stmt = $conn->prepare('INSERT INTO students (full_name, email, phone, password, course, department, address, gender) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bindValue(1, $full_name, SQLITE3_TEXT);
        $stmt->bindValue(2, $email, SQLITE3_TEXT);
        $stmt->bindValue(3, $phone, SQLITE3_TEXT);
        $stmt->bindValue(4, $password, SQLITE3_TEXT);
        $stmt->bindValue(5, $course, SQLITE3_TEXT);
        $stmt->bindValue(6, $department, SQLITE3_TEXT);
        $stmt->bindValue(7, $address, SQLITE3_TEXT);
        $stmt->bindValue(8, $gender, SQLITE3_TEXT);
        $success = $stmt->execute() !== false;
        if (!$success) {
            $errorCode = $conn->lastErrorCode();
        }
    } else {
        $stmt = $conn->prepare('INSERT INTO students (full_name, email, phone, password, course, department, address, gender) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssssss', $full_name, $email, $phone, $password, $course, $department, $address, $gender);
        $success = $stmt->execute();
        if (!$success) {
            $errorCode = $conn->errno;
        }
        $stmt->close();
        $conn->close();
    }

    if ($success) {
        flash('success', 'Registration successful. Please login.');
        header('Location: login.php');
        exit;
    }

    if (!empty($errorCode) && $errorCode == 19) {
        flash('danger', 'Email already exists. Please use another email.');
    } else {
        flash('danger', 'Registration failed.');
    }
}

$pageTitle = 'Register';
include __DIR__ . '/partials/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h3 class="mb-3">Student Registration</h3>
            <?php show_flash(); ?>
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-6"><input class="form-control" name="full_name" placeholder="Full Name" required></div>
                    <div class="col-md-6"><input class="form-control" name="email" type="email" placeholder="Email" required></div>
                    <div class="col-md-6"><input class="form-control" name="phone" placeholder="Phone"></div>
                    <div class="col-md-6"><input class="form-control" name="password" type="password" placeholder="Password" required></div>
                    <div class="col-md-6"><input class="form-control" name="course" placeholder="Course"></div>
                    <div class="col-md-6"><input class="form-control" name="department" placeholder="Department"></div>
                    <div class="col-md-12"><textarea class="form-control" name="address" placeholder="Address"></textarea></div>
                    <div class="col-md-6">
                        <select class="form-select" name="gender">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <button class="btn btn-primary mt-3">Register</button>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php';
