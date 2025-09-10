<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$page_title = 'Purchase Orders';
include IMS_ROOT . '/includes/header.php';
?>
<div class="page-header">
  <h1>Purchase Orders</h1>
</div>
<div class="table-responsive">
  <table class="table table-striped">
    <thead>
      <tr>
        <th>PO Number</th>
        <th>Supplier</th>
        <th>Status</th>
        <th>Date</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      <!-- Loop purchase orders here using your method -->
      <!-- Add code for fetching and looping here if you want -->
      <tr>
        <td>PO2024001</td>
        <td>TechWorld Supplies</td>
        <td>received</td>
        <td>2024-01-15</td>
        <td>2850.00</td>
      </tr>
      <tr>
        <td>PO2024002</td>
        <td>Office Pro Ltd</td>
        <td>sent</td>
        <td>2024-02-01</td>
        <td>1250.00</td>
      </tr>
    </tbody>
  </table>
</div>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
