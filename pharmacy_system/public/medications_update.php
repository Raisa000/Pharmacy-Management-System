<?php 
require '../includes/auth.php'; 
ensure_logged_in(); 

require '../config/db.php'; 

$sql = "UPDATE medications 
        SET name=?, brand=?, dosage_form=?, strength=?, manufacturer=?, price=?, stock_quantity=?, expiry_date=?, reorder_level=? 
        WHERE medication_id=?";

$stmt = mysqli_prepare($con, $sql);

$id         = (int)$_POST['medication_id'];
$name       = $_POST['name'];
$brand      = $_POST['brand'];
$dosage_form= $_POST['dosage_form'];
$strength   = $_POST['strength'];
$manufacturer = $_POST['manufacturer'];
$price      = (float)$_POST['price'];
$stock      = (int)$_POST['stock_quantity'];
$expiry     = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null;
$reorder    = (int)$_POST['reorder_level'];

mysqli_stmt_bind_param(
    $stmt,
    'sssssdissi',
    $name,
    $brand,
    $dosage_form,
    $strength,
    $manufacturer,
    $price,
    $stock,
    $expiry,
    $reorder,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    header('Location: medications_index.php'); 
    exit();
} else {
    echo 'Error: ' . htmlspecialchars(mysqli_error($con));
}
