<?php require '../includes/auth.php'; ensure_logged_in(); ?>
<?php include '../includes/header.php'; ?>
<div class="card p-4 form-card shadow">
<h3 class="mb-3">Add Medication</h3>
<form action="../public/medications_store.php" method="POST">
<div class="row g-3">
<div class="col-md-6">
<label class="form-label">Name</label>
<input class="form-control" name="name" required>
</div>
<div class="col-md-6">
<label class="form-label">Brand</label>
<input class="form-control" name="brand">
</div>
<div class="col-md-6">
<label class="form-label">Dosage Form</label>
<input class="form-control" name="dosage_form">
</div>
<div class="col-md-6">
<label class="form-label">Strength</label>
<input class="form-control" name="strength">
</div>
<div class="col-md-6">
<label class="form-label">Manufacturer</label>
<input class="form-control" name="manufacturer">
</div>
<div class="col-md-3">
<label class="form-label">Price</label>
<input type="number" step="0.01" class="form-control" name="price" required>
</div>
<div class="col-md-3">
<label class="form-label">Stock Quantity</label>
<input type="number" class="form-control" name="stock_quantity" value="0" required>
</div>
<div class="col-md-6">
<label class="form-label">Expiry Date</label>
<input type="date" class="form-control" name="expiry_date">
</div>
<div class="col-md-6">
<label class="form-label">Reorder Level</label>
<input type="number" class="form-control" name="reorder_level" value="0" required>
</div>
</div>
<button class="btn btn-primary mt-3">Save</button>
<a href="/pharmacy_system/public/medications_index.php" class="btn btn-link mt-3">Cancel</a>
</form>
</div>
<?php include '../includes/footer.php'; ?>