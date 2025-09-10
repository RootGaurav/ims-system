<?php
require_once __DIR__ . '/../config/config.php';
require_login();

$page_title = 'Add Location';
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  execute_query(
    "INSERT INTO locations (code, name, type, status) VALUES (?, ?, ?, ?)",
    [$_POST['code'], $_POST['name'], $_POST['type'], $_POST['status']]
  );
  redirect(BASE_URL . 'locations/index.php');
}
include IMS_ROOT . '/includes/header.php';
?>
<div class="page-header"><h1>Add Location</h1></div>
<form method="POST" class="needs-validation" novalidate>
  <div class="mb-3"><label class="form-label">Code</label><input name="code" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Type</label>
    <select name="type" class="form-control">
      <option value="warehouse">Warehouse</option>
      <option value="store">Store</option>
      <option value="transit">Transit</option>
    </select>
  </div>
  <div class="mb-3"><label class="form-label">Status</label>
    <select name="status" class="form-control">
      <option value="active">Active</option>
      <option value="inactive">Inactive</option>
    </select>
  </div>
  <button class="btn btn-primary">Save</button>
</form>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
