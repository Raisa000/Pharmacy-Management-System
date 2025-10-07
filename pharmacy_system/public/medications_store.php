<?php 
require '../includes/auth.php'; 
ensure_logged_in(); 

require '../config/db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $dosage_form = $_POST['dosage_form'];
    $strength = $_POST['strength'];
    $manufacturer = $_POST['manufacturer'];
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];
    $expiry = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : NULL;
    $reorder = $_POST['reorder_level'];

    $sql = "INSERT INTO medications (name, brand, dosage_form, strength, manufacturer, price, stock_quantity, expiry_date, reorder_level) VALUES (?,?,?,?,?,?,?,?,?)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 'sssssdiss', $name, $brand, $dosage_form, $strength, $manufacturer, $price, $stock, $expiry, $reorder);

    if (mysqli_stmt_execute($stmt)) {
        header('Location: /pharmacy_system/public/medications_index.php');
        exit();
    } else {
        echo '<div class="alert alert-danger mt-3">Error: '.htmlspecialchars(mysqli_error($con)).'</div>';
    }

    mysqli_stmt_close($stmt);
}
?>
