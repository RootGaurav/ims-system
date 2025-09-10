<?php
require_once '../config/config.php';
require_once '../classes/Stock.php';
require_login();

$stockObj = new Stock();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $res = $stockObj->adjustStock(
    $_POST['product_id'],
    $_POST['location_id'],
    $_POST['qty_delta'],
    'adjustment',
    $_POST['reason'] ?? 'Manual Adjustment'
  );
  if ($res['success']) {
    set_flash_message("New quantity: {$res['new_quantity']}", 'success');
    redirect('index.php');
  } else {
    $error = $res['message'];
  }
}

include '../includes/header.php';
?>
<div class="page-header"><h1>Adjust Stock</h1></div>
<?php if($error):?><div class="alert alert-danger"><?php echo htmlspecialchars($error);?></div><?php endif;?>
<form method="POST" class="needs-validation" novalidate>
  <div class="mb-3">
    <label class="form-label">Product ID</label>
    <input name="product_id" class="form-control" required>
    <div class="invalid-feedback">Required</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Location ID</label>
    <input name="location_id" class="form-control" required>
    <div class="invalid-feedback">Required</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Quantity Delta (+/-)</label>
    <input name="qty_delta" type="number" step="0.01" class="form-control" required>
    <div class="invalid-feedback">Required</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Reason</label>
    <input name="reason" class="form-control">
  </div>
  <button class="btn btn-primary">Apply</button>
</form>
<?php include '../includes/footer.php'; ?>
