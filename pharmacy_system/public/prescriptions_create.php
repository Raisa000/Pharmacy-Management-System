<?php 
require '../includes/auth.php'; 
ensure_logged_in(); 

require '../config/db.php'; 
include '../includes/header.php'; 
?>

<div class="card p-4 form-card shadow">
    <h3 class="mb-3">Add Prescription</h3>
    <?php 
    $meds = mysqli_query($con, 'SELECT medication_id, name FROM medications ORDER BY name'); 
    ?>
    <form action="/pharmacy_system/public/prescriptions_store.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Medication</label>
            <select name="medication_id" class="form-select" required>
                <option value="">Select medication</option>
                <?php while($m=mysqli_fetch_assoc($meds)): ?>
                <option value="<?php echo $m['medication_id']; ?>">
                    <?php echo htmlspecialchars($m['name']); ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Date Issued</label>
            <input type="date" name="date_issued" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Dosage</label>
            <input name="dosage" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Quantity Prescribed</label>
            <input type="number" name="quantity_prescribed" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Duration (days)</label>
            <input type="number" name="duration" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Instructions</label>
            <textarea name="instructions" class="form-control"></textarea>
        </div>
        <button class="btn btn-secondary">Save</button>
        <a href="/pharmacy_system/public/prescriptions_index.php" class="btn btn-link">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
