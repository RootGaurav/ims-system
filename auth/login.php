<?php
require_once __DIR__ . '/../config/config.php';
require_once IMS_ROOT . '/classes/User.php';

if (is_logged_in()) redirect(BASE_URL.'index.php');

$error='';
$posted_role = '';

if ($_SERVER['REQUEST_METHOD']==='POST'){
  if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $error='Invalid request.';
  } else {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $posted_role = trim($_POST['role'] ?? '');

    $u = new User();
    // Fetch user record by username/email
    $row = fetch_one("SELECT user_id,username,email,password,role,full_name,status FROM users WHERE (username=? OR email=?) LIMIT 1", [$username,$username]);
    if (!$row || $row['status'] !== 'active') {
      $error = 'Invalid credentials';
    } elseif (!password_verify($password, $row['password'])) {
      $error = 'Invalid credentials';
    } elseif ($posted_role && strcasecmp($posted_role, $row['role']) !== 0) {
      // Enforce that the chosen interface matches DB role
      $error = 'Selected role does not match account role';
    } else {
      $_SESSION['user_id']   = $row['user_id'];
      $_SESSION['username']  = $row['username'];
      $_SESSION['user_role'] = $row['role'];
      $_SESSION['full_name'] = $row['full_name'] ?? $row['username'];

      log_activity($row['user_id'],'login','User logged in');

      // Optional: role-based landing
      $role = strtolower($row['role']);
      switch ($role) {
        case 'admin':
          redirect(BASE_URL . 'admin/users.php'); // admin starts at user mgmt
          break;
        case 'manager':
          redirect(BASE_URL . 'reports/stock_report.php');
          break;
        case 'staff':
          redirect(BASE_URL . 'orders/purchase_orders.php');
          break;
        default:
          redirect(BASE_URL . 'index.php'); // viewer and others
      }
    }
  }
}
?>
<!DOCTYPE html>
<html><head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - <?php echo APP_NAME; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo rtrim(BASE_URL,'/'); ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh;background:#f0f2f5;">
<div class="card p-4" style="width:380px;">
  <h4 class="text-center mb-3"><?php echo APP_NAME; ?></h4>
  <?php if($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
  <form method="POST" class="needs-validation" novalidate>
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    <div class="mb-3">
      <label class="form-label">Username or Email</label>
      <input class="form-control" name="username" required autofocus>
      <div class="invalid-feedback">Required</div>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" class="form-control" name="password" required>
      <div class="invalid-feedback">Required</div>
    </div>

    <div class="mb-3">
      <label class="form-label">Login as</label>
      <div class="d-flex gap-3">
        <?php
          $roles = ['admin'=>'Admin','manager'=>'Manager','staff'=>'Staff','viewer'=>'Viewer'];
          foreach ($roles as $val=>$label):
        ?>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="role" id="r_<?php echo $val; ?>" value="<?php echo $val; ?>" <?php echo ($posted_role===$val)?'checked':''; ?>>
          <label class="form-check-label" for="r_<?php echo $val; ?>"><?php echo $label; ?></label>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="form-text">Pick the interface; it must match the account’s role to proceed.</div>
    </div>

    <button class="btn btn-primary w-100">Login</button>
  </form>
</div>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.needs-validation').forEach(form=>{
  form.addEventListener('submit',e=>{
    if(!form.checkValidity()){ e.preventDefault(); e.stopPropagation(); }
    form.classList.add('was-validated');
  });
});
</script>
</body></html>
