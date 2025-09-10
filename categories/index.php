<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$page_title='Categories';
include IMS_ROOT . '/includes/header.php';
$categories = fetch_all("SELECT * FROM categories ORDER BY name");
?>
<div class="page-header">
  <h1>Categories</h1>
</div>
<div class="table-responsive">
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Name</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach($categories as $c): ?>
      <tr>
        <td><?php echo $c['category_id']; ?></td>
        <td><?php echo htmlspecialchars($c['name']); ?></td>
        <td><?php echo htmlspecialchars($c['status']); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
