<?php 
include '../config/db.php';  

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../includes/header.php'; 
?>

<div class="form-card card p-4 shadow">
    <h3 class="mb-3">Sign in</h3>
    <form action="login.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="pass" class="form-control" required>
        </div>
        <button class="btn btn-primary">Login</button>
        <a href="register.php" class="btn btn-link">Create account</a>
    </form>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['pass'];

    $sql = "SELECT id, name, email, pass FROM candidate WHERE email = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($res)) {
        if (password_verify($pass, $row['pass'])) {
            
            $_SESSION['id']    = $row['id'];
            $_SESSION['name']  = $row['name'];
            $_SESSION['email'] = $row['email'];

            
            header('Location: dashboard.php');
            exit();
        }
    }

 
    echo '<div class="alert alert-danger mt-3">Invalid email or password.</div>';

    mysqli_stmt_close($stmt);
}
?>

<?php include '../includes/footer.php'; ?>
