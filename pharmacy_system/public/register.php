<?php
include '../config/db.php';  

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../includes/header.php';
?>

<div class="form-card card p-4 shadow">
    <h3 class="mb-3">Create account</h3>
    <form action="register.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" name="submit">Register</button>
        <a href="login.php" class="btn btn-link">Have an account? Login</a>
    </form>
</div>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $hashed = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO candidate (name, email, pass) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $hashed);

    if (mysqli_stmt_execute($stmt)) {
        echo '<div class="alert alert-success mt-3">✅ Registration successful. You may <a href="login.php">login now</a>.</div>';
    } else {
        echo '<div class="alert alert-danger mt-3">❌ Error: ' . htmlspecialchars(mysqli_error($con)) . '</div>';
    }

    mysqli_stmt_close($stmt);
}

include '../includes/footer.php';
?>
