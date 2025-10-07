<?php 
require '../includes/auth.php'; 
ensure_logged_in(); 

require '../config/db.php'; 

include '../includes/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Medications</h3>
    <a href="medications_create.php" class="btn btn-primary">Add New</a>
</div>

<?php
$res = mysqli_query($con, "SELECT * FROM medications ORDER BY medication_id DESC");
?>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Brand</th>
            <th>Form</th>
            <th>Strength</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Expiry</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($res)): ?>
        <tr class="<?php echo ($row['stock_quantity'] <= $row['reorder_level']) ? 'table-warning' : '';?>">
            <td><?php echo $row['medication_id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['brand']); ?></td>
            <td><?php echo htmlspecialchars($row['dosage_form']); ?></td>
            <td><?php echo htmlspecialchars($row['strength']); ?></td>
            <td><?php echo number_format($row['price'],2); ?></td>
            <td><?php echo (int)$row['stock_quantity']; ?></td>
            <td><?php echo htmlspecialchars($row['expiry_date']); ?></td>
            <td>
                <a class="btn btn-sm btn-outline-secondary" href="medications_edit.php?id=<?php echo $row['medication_id']; ?>">Edit</a>
                <a class="btn btn-sm btn-outline-danger" href="medications_delete.php?id=<?php echo $row['medication_id']; ?>" onclick="return confirm('Delete this item?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
