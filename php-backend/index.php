<?php
require_once __DIR__ . '/init.php';
$pageTitle = 'Smart Hostel Home';
include __DIR__ . '/partials/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h1>Welcome to Smart Hostel Management</h1>
            <p>Use the buttons below to login or register as a student.</p>
            <div class="d-flex gap-2">
                <a class="btn btn-primary" href="login.php">Login</a>
                <a class="btn btn-secondary" href="register.php">Register</a>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php';
