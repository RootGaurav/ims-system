<?php
require_once __DIR__ . '/../config/config.php';
require_permission('admin');
$page_title='User Management';
include IMS_ROOT . '/includes/header.php';
$users = fetch_all("SELECT user_id,username,email,role,full_name,status,created_at FROM users ORDER BY created_at DESC");
?>
<div class="page-header"><h1>User Management</h1></div>
<div class="table-responsive">
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach($users as $u): ?>
      <tr>
        <td><?php echo $u['user_id']; ?></td>
        <td><?php echo htmlspecialchars($u['username']); ?></td>
        <td><?php echo htmlspecialchars($u['email']); ?></td>
        <td><?php echo htmlspecialchars($u['role']); ?></td>
        <td><?php echo htmlspecialchars($u['status']); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include IMS_ROOT . '/includes/footer.php'; ?>
