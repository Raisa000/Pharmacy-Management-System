<?php 
require '../includes/auth.php'; 
ensure_logged_in(); 

require '../config/db.php'; 

include '../includes/header.php'; 

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($con, 'SELECT * FROM medications WHERE medication_id=?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$med = mysqli_fetch_assoc($res);

if (!$med) { 
    echo '<div class="alert alert-danger">Medication not found</div>'; 
    include '../includes/footer.php'; 
    exit(); 
}
?>

<div class="card p-4 form-card shadow">
    <h3 class="mb-3">Edit Medication</h3>
    <form action="medications_update.php" method="POST">
        <input type="hidden" name="medication_id" value="<?php echo $med['medication_id']; ?>">
        <div class="row g-3">
            <?php 
            function fld($label, $name, $value, $type='text') {
                echo "<div class='col-md-6'>
                        <label class='form-label'>$label</label>
                        <input type='$type' class='form-control' name='$name' value='".htmlspecialchars($value, ENT_QUOTES)."'>
                      </div>";
            }

            fld('Name','name',$med['name']);
            fld('Brand','brand',$med['brand']);
            fld('Dosage Form','dosage_form',$med['dosage_form']);
            fld('Strength','strength',$med['strength']);
            fld('Manufacturer','manufacturer',$med['manufacturer']);
            fld('Price','price',$med['price'],'number');
            fld('Stock Quantity','stock_quantity',$med['stock_quantity'],'number');
            fld('Expiry Date','expiry_date',$med['expiry_date'],'date');
            fld('Reorder Level','reorder_level',$med['reorder_level'],'number');
            ?>
        </div>
        <button type="submit" name="submit" class="btn btn-primary mt-3">Update</button>
        <a href="medications_index.php" class="btn btn-link mt-3">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
