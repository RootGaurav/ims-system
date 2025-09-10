<?php
require_once __DIR__ . '/../config/config.php';
require_login();

$page_title = 'Create Sales Order';

$customerList = fetch_all("SELECT customer_id, name FROM customers");
$productList = fetch_all("SELECT product_id, sku, name FROM products WHERE status='active'");

include IMS_ROOT . '/includes/header.php';
?>
<div class="page-header"><h1>Create Sales Order</h1></div>
<form method="POST" class="needs-validation" novalidate>
  <div class="mb-3">
    <label class="form-label">Customer</label>
    <select name="customer_id" class="form-control" required>
      <option value="">Select Customer</option>
      <?php foreach ($customerList as $c): ?>
      <option value="<?php echo $c['customer_id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
      <?php endforeach; ?>
    </select>
    <div class="invalid-feedback">Required</div>
  </div>
  <h5>Items</h5>
  <div id="so-items">
    <div class="item-row row mb-2">
      <div class="col"><select name="product_id[]" class="form-control" required>
        <option value="">Select Product</option>
        <?php foreach ($productList as $p): ?>
        <option value="<?php echo $p['product_id']; ?>"><?php echo htmlspecialchars($p['sku'].' - '.$p['name']); ?></option>
        <?php endforeach; ?>
      </select></div>
      <div class="col"><input name="quantity[]" type="number" step="0.01" class="form-control" placeholder="Qty" required></div>
      <div class="col"><button type="button" class="btn btn-danger remove-item">–</button></div>
    </div>
  </div>
  <button type="button" id="add-item" class="btn btn-secondary mb-3">Add Item</button><br>
  <button class="btn btn-primary">Save SO</button>
</form>
<script>
document.getElementById('add-item').addEventListener('click',()=>{
  const row = document.querySelector('.item-row').cloneNode(true);
  row.querySelectorAll('input').forEach(i=>i.value='');
  document.getElementById('so-items').append(row);
});
document.getElementById('so-items').addEventListener('click',e=>{
  if(e.target.classList.contains('remove-item')){
    e.target.closest('.item-row').remove();
  }
});
</script>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
