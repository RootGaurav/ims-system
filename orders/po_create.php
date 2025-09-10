<?php
require_once __DIR__ . '/../config/config.php';
require_login();

$page_title = 'Create Purchase Order';

$supplierList = fetch_all("SELECT supplier_id, name FROM suppliers");
$productList = fetch_all("SELECT product_id, sku, name FROM products WHERE status='active'");

include IMS_ROOT . '/includes/header.php';
?>
<div class="page-header"><h1>Create Purchase Order</h1></div>
<form method="POST" class="needs-validation" novalidate>
  <div class="mb-3">
    <label class="form-label">Supplier</label>
    <select name="supplier_id" class="form-control" required>
      <option value="">Select Supplier</option>
      <?php foreach ($supplierList as $s): ?>
      <option value="<?php echo $s['supplier_id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
      <?php endforeach; ?>
    </select>
    <div class="invalid-feedback">Required</div>
  </div>
  <h5>Items</h5>
  <div id="po-items">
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
  <button class="btn btn-primary">Save PO</button>
</form>
<script>
document.getElementById('add-item').addEventListener('click',()=>{
  const row = document.querySelector('.item-row').cloneNode(true);
  row.querySelectorAll('input').forEach(i=>i.value='');
  document.getElementById('po-items').append(row);
});
document.getElementById('po-items').addEventListener('click',e=>{
  if(e.target.classList.contains('remove-item')){
    e.target.closest('.item-row').remove();
  }
});
</script>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
