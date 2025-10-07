<?php 
require '../includes/auth.php'; 
ensure_logged_in(); 

require '../config/db.php'; 

$med_id = (int)$_POST['medication_id'];
$qty = max(1,(int)$_POST['quantity']);

$stmt = mysqli_prepare($con, 'SELECT price, stock_quantity FROM medications WHERE medication_id=?');
mysqli_stmt_bind_param($stmt,'i',$med_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$med = mysqli_fetch_assoc($res);
if(!$med){ die('Invalid medication'); }

$ppu = isset($_POST['ppu']) && $_POST['ppu']!=='' ? (float)$_POST['ppu'] : (float)$med['price'];
$total = $ppu * $qty;

if ($med['stock_quantity'] < $qty) {
    die('Not enough stock.');
}

mysqli_begin_transaction($con);
try {

    $ins = mysqli_prepare($con,'INSERT INTO sales (medication_id, sale_date, quantity_sold, price_per_unit, total_price) VALUES (?,?,?,?,?)');
    $now = date('Y-m-d H:i:s');
    mysqli_stmt_bind_param($ins,'isidd',$med_id,$now,$qty,$ppu,$total);
    mysqli_stmt_execute($ins);

    $upd = mysqli_prepare($con,'UPDATE medications SET stock_quantity = stock_quantity - ? WHERE medication_id=?');
    mysqli_stmt_bind_param($upd,'ii',$qty,$med_id);
    mysqli_stmt_execute($upd);

    mysqli_commit($con);
    header('Location: /pharmacy_system/public/sales_index.php');
    exit();
} catch (Throwable $e) {
    mysqli_rollback($con);
    echo 'Error: '.htmlspecialchars($e->getMessage());
}
?>
