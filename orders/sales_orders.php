<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$page_title = 'Sales Orders';
include IMS_ROOT . '/includes/header.php';
?>
<div class="page-header">
  <h1>Sales Orders</h1>
</div>
<div class="table-responsive">
  <table class="table table-striped">
    <thead>
      <tr>
        <th>SO Number</th>
        <th>Customer</th>
        <th>Status</th>
        <th>Date</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      <!-- Loop through your sales orders here -->
      <tr>
        <td>SO2024001</td>
        <td>ABC Traders</td>
        <td>completed</td>
        <td>2024-02-15</td>
        <td>4500.00</td>
      </tr>
      <tr>
        <td>SO2024002</td>
        <td>XYZ Stores</td>
        <td>pending</td>
        <td>2024-03-01</td>
        <td>2200.00</td>
      </tr>
    </tbody>
  </table>
</div>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
