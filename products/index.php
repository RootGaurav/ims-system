<?php
require_once __DIR__ . '/../config/config.php';
require_once IMS_ROOT . '/classes/Product.php';
require_login();

$productObj = new Product();
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$products = $productObj->getAll($page, $per_page);

$page_title='Products';
include IMS_ROOT . '/includes/header.php';
?>
<div class="page-header d-flex justify-content-between align-items-center">
  <h1 class="m-0">Products</h1>
</div>
<div class="table-responsive">
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>SKU</th><th>Name</th><th>Price</th><th>Stock</th></tr></thead>
    <tbody>
      <?php foreach($products as $p): ?>
      <tr>
        <td><?php echo (int)$p['product_id']; ?></td>
        <td><?php echo htmlspecialchars($p['sku']); ?></td>
        <td><?php echo htmlspecialchars($p['name']); ?></td>
        <td><?php echo format_currency($p['unit_price']); ?></td>
        <td><?php echo number_format((float)($p['total_stock'] ?? 0),2); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
