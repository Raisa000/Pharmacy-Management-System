<?php 
require '../includes/auth.php'; 
ensure_logged_in(); 

require '../config/db.php'; 
include '../includes/header.php'; 
?>

<h3>Prescriptions</h3>

<?php
$sql = "SELECT p.prescription_id, p.date_issued, p.dosage, p.quantity_prescribed, p.duration, p.instructions, m.name AS med_name
        FROM prescriptions p 
        JOIN medications m ON p.medication_id = m.medication_id 
        ORDER BY p.prescription_id DESC";
$res = mysqli_query($con, $sql);
?>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Medication</th>
            <th>Dosage</th>
            <th>Qty</th>
            <th>Duration</th>
            <th>Instructions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td><?php echo $row['prescription_id']; ?></td>
            <td><?php echo $row['date_issued']; ?></td>
            <td><?php echo htmlspecialchars($row['med_name']); ?></td>
            <td><?php echo htmlspecialchars($row['dosage']); ?></td>
            <td><?php echo (int)$row['quantity_prescribed']; ?></td>
            <td><?php echo (int)$row['duration']; ?></td>
            <td><?php echo htmlspecialchars($row['instructions']); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<a class="btn btn-secondary" href="/pharmacy_system/public/prescriptions_create.php">Add Prescription</a>

<?php include '../includes/footer.php'; ?>
