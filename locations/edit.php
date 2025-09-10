<?php
require_once __DIR__ . '/../config/config.php';
require_login();

$page_title = 'Edit Location';
$error = '';
$id = $_GET['id'] ?? null;
$loc = $id ? fetch_one("SELECT * FROM locations WHERE location_id = ?", [$id]) : null;
if (!$loc) redirect(BASE_URL . 'locations/index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    execute_query(
        "UPDATE locations SET code=?, name=?, type=?, status=? WHERE location_id=?",
        [$_POST['code'], $_POST['name'], $_POST['type'], $_POST['status'], $id]
    );
    redirect(BASE_URL . 'locations/index.php');
}
include IMS_ROOT . '/includes/header.php';
?>
<div class="page-header"><h1>Edit Location</h1></div>
<form method="POST" class="needs-validation" novalidate>
  <div class="mb-3"><label class="form-label">Code</label>
    <input name="code" class="form-control" value="<?php echo htmlspecialchars($loc['code']); ?>" required>
  </div>
  <div class="mb-3"><label class="form-label">Name</label>
    <input name="name" class="form-control" value="<?php echo htmlspecialchars($loc['name']); ?>" required>
  </div>
  <div class="mb-3"><label class="form-label">Type</label>
    <select name="type" class="form-control">
      <option value="warehouse" <?php if($loc['type']=='warehouse')echo'selected';?>>Warehouse</option>
      <option value="store" <?php if($loc['type']=='store')echo'selected';?>>Store</option>
      <option value="transit" <?php if($loc['type']=='transit')echo'selected';?>>Transit</option>
    </select>
  </div>
  <div class="mb-3"><label class="form-label">Status</label>
    <select name="status" class="form-control">
      <option value="active" <?php if($loc['status']=='active')echo'selected';?>>Active</option>
      <option value="inactive" <?php if($loc['status']=='inactive')echo'selected';?>>Inactive</option>
    </select>
  </div>
  <button class="btn btn-primary">Update</button>
</form>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
