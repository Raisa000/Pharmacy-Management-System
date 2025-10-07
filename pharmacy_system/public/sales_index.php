<?php 
require '../includes/auth.php'; 
ensure_logged_in(); 

require '../config/db.php'; 
include '../includes/header.php'; 
?>

<h3>Sales</h3>

<?php
$sql = "SELECT s.sale_id, s.sale_date, s.quantity_sold, s.price_per_unit, s.total_price, m.name AS med_name
        FROM sales s 
        JOIN medications m ON s.medication_id = m.medication_id
        ORDER BY s.sale_id DESC";
$res = mysqli_query($con, $sql);
?>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Medication</th>
            <th>Qty</th>
            <th>Unit Price</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td><?php echo $row['sale_id']; ?></td>
            <td><?php echo $row['sale_date']; ?></td>
            <td><?php echo htmlspecialchars($row['med_name']); ?></td>
            <td><?php echo (int)$row['quantity_sold']; ?></td>
            <td><?php echo number_format($row['price_per_unit'], 2); ?></td>
            <td><?php echo number_format($row['total_price'], 2); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<a class="btn btn-success" href="/pharmacy_system/public/sales_create.php">Record Sale</a>

<?php include '../includes/footer.php'; ?>
