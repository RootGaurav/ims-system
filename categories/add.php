<?php
require_once __DIR__ . '/../config/config.php';
require_login();

$page_title = 'Add Category';
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  execute_query(
    "INSERT INTO categories (name, description, status) VALUES (?, ?, ?)",
    [$_POST['name'], $_POST['description'], $_POST['status']]
  );
  redirect(BASE_URL . 'categories/index.php');
}
include IMS_ROOT . '/includes/header.php';
?>
<div class="page-header"><h1>Add Category</h1></div>
<form method="POST" class="needs-validation" novalidate>
  <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control"></textarea></div>
  <div class="mb-3"><label class="form-label">Status</label>
    <select name="status" class="form-control">
      <option value="active">Active</option>
      <option value="inactive">Inactive</option>
    </select>
  </div>
  <button class="btn btn-primary">Save</button>
</form>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
