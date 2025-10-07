<?php 
require '../includes/auth.php'; 
ensure_logged_in(); 

require '../config/db.php'; 

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($con, 'DELETE FROM medications WHERE medication_id=?');
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {

    header('Location: medications_index.php');
    exit();
}

echo 'Error: ' . htmlspecialchars(mysqli_error($con));
