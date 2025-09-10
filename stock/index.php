<?php
require_once __DIR__ . '/../config/config.php';
require_once IMS_ROOT . '/classes/Stock.php';
require_login();

$stockObj = new Stock();
$data = $stockObj->getStockSummary(1, 50);

$page_title='Stock';
include IMS_ROOT . '/includes/header.php';
?>
<div class="page-header"><h1>Stock Overview</h1></div>
<div class="table-responsive">
  <table class="table table-striped">
    <thead><tr><th>Product</th><th>Location</th><th>Available</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach($data as $r): ?>
      <tr>
        <td><?php echo htmlspecialchars($r['product_name']); ?></td>
        <td><?php echo htmlspecialchars($r['location_name']); ?></td>
        <td><?php echo number_format((float)$r['current_stock'] - (float)$r['reserved_stock'],2); ?></td>
        <td><?php echo htmlspecialchars($r['stock_status']); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
