<?php 
require '../includes/auth.php'; 
ensure_logged_in(); 

require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $med_id = (int)$_POST['medication_id'];
    $date = $_POST['date_issued'];
    $dosage = $_POST['dosage'];
    $qty = (int)$_POST['quantity_prescribed'];
    $duration = $_POST['duration'] !== '' ? (int)$_POST['duration'] : NULL;
    $inst = $_POST['instructions'];

    $sql = "INSERT INTO prescriptions (medication_id, date_issued, dosage, quantity_prescribed, duration, instructions) VALUES (?,?,?,?,?,?)";
    $stmt = mysqli_prepare($con, $sql);

    mysqli_stmt_bind_param($stmt,'issiis', $med_id, $date, $dosage, $qty, $duration, $inst);

    if(mysqli_stmt_execute($stmt)){
        header('Location: /pharmacy_system/public/prescriptions_index.php');
        exit();
    } else {
        echo '<div class="alert alert-danger mt-3">Error: '.htmlspecialchars(mysqli_error($con)).'</div>';
    }

    mysqli_stmt_close($stmt);
}
?>
