<?php
require_once __DIR__ . '/../config/config.php';
require_login();

$page_title = 'Edit Category';
$error = '';
$id = $_GET['id'] ?? null;
$cat = $id ? fetch_one("SELECT * FROM categories WHERE category_id = ?", [$id]) : null;
if (!$cat) redirect(BASE_URL . 'categories/index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    execute_query(
        "UPDATE categories SET name=?, description=?, status=? WHERE category_id=?",
        [$_POST['name'], $_POST['description'], $_POST['status'], $id]
    );
    redirect(BASE_URL . 'categories/index.php');
}
include IMS_ROOT . '/includes/header.php';
?>
<div class="page-header"><h1>Edit Category</h1></div>
<form method="POST" class="needs-validation" novalidate>
  <div class="mb-3"><label class="form-label">Name</label>
    <input name="name" class="form-control" value="<?php echo htmlspecialchars($cat['name']); ?>" required>
  </div>
  <div class="mb-3"><label class="form-label">Description</label>
    <textarea name="description" class="form-control"><?php echo htmlspecialchars($cat['description']); ?></textarea>
  </div>
  <div class="mb-3"><label class="form-label">Status</label>
    <select name="status" class="form-control">
      <option value="active" <?php if($cat['status']=='active')echo'selected';?>>Active</option>
      <option value="inactive" <?php if($cat['status']=='inactive')echo'selected';?>>Inactive</option>
    </select>
  </div>
  <button class="btn btn-primary">Update</button>
</form>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
