<?php 
require '../includes/auth.php'; 
ensure_logged_in(); 

require '../config/db.php'; 
include '../includes/header.php'; 
?>

<div class="card p-4 form-card shadow">
    <h3 class="mb-3">Record Sale</h3>
    <?php 
    $meds = mysqli_query($con, 'SELECT medication_id, name, price, stock_quantity FROM medications ORDER BY name'); 
    ?>
    <form action="/pharmacy_system/public/sales_store.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Medication</label>
            <select name="medication_id" class="form-select" required>
                <option value="">Select medication</option>
                <?php while($m=mysqli_fetch_assoc($meds)): ?>
                <option value="<?php echo $m['medication_id']; ?>">
                    <?php echo htmlspecialchars($m['name']).' (৳'.number_format($m['price'],2).', Stock: '.$m['stock_quantity'].')'; ?>
                </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" min="1" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price per unit (override optional)</label>
            <input type="number" step="0.01" name="ppu" class="form-control" placeholder="Leave blank to use medication price">
        </div>
        <button class="btn btn-success">Save</button>
        <a href="/pharmacy_system/public/sales_index.php" class="btn btn-link">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
