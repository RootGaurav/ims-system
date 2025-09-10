<?php
require_once __DIR__ . '/config/config.php';
require_once IMS_ROOT . '/classes/User.php';
require_once IMS_ROOT . '/classes/Product.php';
require_once IMS_ROOT . '/classes/Stock.php';

require_login();

$product = new Product();
$stock   = new Stock();

$total_products  = $product->getCount();
$low_stock_items = count($product->getLowStock());
$stock_alerts    = count($stock->getStockAlerts());

$page_title = 'Dashboard';
include IMS_ROOT . '/includes/header.php';
?>
<div class="page-header">
  <h1 class="page-title"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
  <p class="page-subtitle">Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User'); ?></p>
</div>

<div class="row g-3">
  <div class="col-md-4"><div class="card p-3 text-center"><div class="fs-1 text-primary"><i class="bi bi-box-seam"></i></div><div class="h2 mb-0"><?php echo $total_products; ?></div><small>Total Products</small></div></div>
  <div class="col-md-4"><div class="card p-3 text-center"><div class="fs-1 text-warning"><i class="bi bi-exclamation-triangle"></i></div><div class="h2 mb-0"><?php echo $low_stock_items; ?></div><small>Low Stock Items</small></div></div>
  <div class="col-md-4"><div class="card p-3 text-center"><div class="fs-1 text-danger"><i class="bi bi-bell"></i></div><div class="h2 mb-0"><?php echo $stock_alerts; ?></div><small>Stock Alerts</small></div></div>
</div>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
