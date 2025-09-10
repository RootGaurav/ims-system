<?php
require_once __DIR__ . '/../config/config.php';
require_once IMS_ROOT . '/classes/Stock.php';
require_login();

$stockObj = new Stock();
$data = $stockObj->getStockSummary(1, 100);

$page_title = 'Stock Report';
include IMS_ROOT . '/includes/header.php';
?>
<div class="page-header">
  <h1>Stock Report</h1>
</div>
<div class="table-responsive">
  <table class="table table-striped">
    <thead>
      <tr><th>Product</th><th>Location</th><th>Available</th><th>Status</th></tr>
    </thead>
    <tbody>
      <?php foreach ($data as $row): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['product_name']); ?></td>
        <td><?php echo htmlspecialchars($row['location_name']); ?></td>
        <td><?php echo number_format((float)$row['current_stock'],2); ?></td>
        <td><?php echo htmlspecialchars($row['stock_status']); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
