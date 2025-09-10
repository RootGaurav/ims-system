<?php
require_once __DIR__ . '/../config/config.php';
require_once IMS_ROOT . '/classes/Stock.php';
require_login();

$stockObj = new Stock();
$data = $stockObj->getStockSummary(1, 100);

$page_title = 'Movement Report';
include IMS_ROOT . '/includes/header.php';
?>
<div class="page-header">
  <h1>Movement Report</h1>
</div>
<form class="row g-3 mb-3">
  <div class="col-auto">
    <label class="form-label">Start</label>
    <input type="date" name="start" class="form-control" value="<?php echo $_GET['start'] ?? date('Y-m-01'); ?>">
  </div>
  <div class="col-auto">
    <label class="form-label">End</label>
    <input type="date" name="end" class="form-control" value="<?php echo $_GET['end'] ?? date('Y-m-d'); ?>">
  </div>
  <div class="col-auto pt-4">
    <button class="btn btn-primary">Filter</button>
  </div>
</form>
<div class="table-responsive">
  <table class="table table-striped">
    <thead><tr>
      <th>Date</th><th>Type</th><th>Product</th><th>Location</th><th>In</th><th>Out</th>
    </tr></thead>
    <tbody>
      <!-- Placeholder data for demo -->
      <tr><td>2024-01-02</td><td>purchase</td><td>Printer Paper</td><td>Main Warehouse</td><td>10</td><td>0</td></tr>
      <tr><td>2024-01-04</td><td>sales</td><td>Printer Paper</td><td>Main Warehouse</td><td>0</td><td>2</td></tr>
    </tbody>
  </table>
</div>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
