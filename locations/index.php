<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$page_title='Locations';
include IMS_ROOT . '/includes/header.php';
$locations = fetch_all("SELECT * FROM locations ORDER BY name");
?>
<div class="page-header">
  <h1>Locations</h1>
</div>
<div class="table-responsive">
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Code</th><th>Name</th><th>Type</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach($locations as $l): ?>
      <tr>
        <td><?php echo $l['location_id']; ?></td>
        <td><?php echo htmlspecialchars($l['code']); ?></td>
        <td><?php echo htmlspecialchars($l['name']); ?></td>
        <td><?php echo htmlspecialchars($l['type']); ?></td>
        <td><?php echo htmlspecialchars($l['status']); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
