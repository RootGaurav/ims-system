<?php
require_once './config/config.php';
require_once './classes/Product.php';
require_login();

$categoryObj = new Category(); // assume class exists
$categories = fetch_all("SELECT * FROM categories WHERE status='active'");

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $productObj = new Product();
  $result = $productObj->create($_POST);
  if ($result['success']) {
    set_flash_message('Product created','success');
    redirect('index.php');
  } else {
    $error = $result['message'];
  }
}

include '../includes/header.php';
?>
<div class="page-header">
  <h1>Add Product</h1>
</div>
<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<form method="POST" class="needs-validation" novalidate>
  <div class="mb-3">
    <label class="form-label">SKU</label>
    <input name="sku" class="form-control" required>
    <div class="invalid-feedback">Required</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" required>
    <div class="invalid-feedback">Required</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-control" required>
      <option value="">Select</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?php echo $c['category_id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
      <?php endforeach; ?>
    </select>
    <div class="invalid-feedback">Required</div>
  </div>
  <div class="mb-3">
    <label class="form-label">Unit Price</label>
    <input name="unit_price" type="number" step="0.01" class="form-control">
  </div>
  <button class="btn btn-primary">Save</button>
</form>
<?php include '../includes/footer.php'; ?>
