<?php 
require '../includes/auth.php'; 
ensure_logged_in(); 

require '../config/db.php'; 

include '../includes/header.php'; 

$total_meds = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM medications"))[0] ?? 0;
$low_stock = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM medications WHERE stock_quantity <= reorder_level"))[0] ?? 0;
$today_sales = mysqli_fetch_row(mysqli_query($con, "SELECT COALESCE(SUM(total_price),0) FROM sales WHERE DATE(sale_date)=CURDATE()"))[0] ?? 0;
?>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card shadow p-3">
            <h5>Total Medications</h5>
            <div class="display-6"><?php echo (int)$total_meds; ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow p-3">
            <h5>Low Stock Items</h5>
            <div class="display-6"><?php echo (int)$low_stock; ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow p-3">
            <h5>Today Sales (৳)</h5>
            <div class="display-6"><?php echo number_format($today_sales,2); ?></div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="medications_create.php" class="btn btn-primary">Add Medication</a>
    <a href="sales_create.php" class="btn btn-success">Record Sale</a>
    <a href="prescriptions_create.php" class="btn btn-secondary">Add Prescription</a>
    
</div>

<?php include '../includes/footer.php'; ?>
