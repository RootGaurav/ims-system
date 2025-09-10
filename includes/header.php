<?php if (!isset($page_title)) { $page_title = 'Dashboard'; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo htmlspecialchars($page_title); ?> - <?php echo APP_NAME; ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?php echo rtrim(BASE_URL, '/'); ?>/assets/css/style.css" rel="stylesheet">

  <meta name="csrf-token" content="<?php echo generate_csrf_token(); ?>"/>
</head>
<body>
<nav class="navbar main-header px-3">
  <button id="sidebarToggle" class="btn btn-link text-white"><i class="bi bi-list fs-4"></i></button>
  <a class="navbar-brand text-white" href="<?php echo rtrim(BASE_URL, '/'); ?>/index.php">
    <i class="bi bi-box-seam me-2"></i> <?php echo APP_NAME; ?>
  </a>
  <div class="ms-auto d-flex align-items-center gap-3">
    <?php if (is_logged_in()): ?>
      <span class="text-white small d-none d-md-inline"><?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? ''); ?> (<?php echo htmlspecialchars(get_current_user_role()); ?>)</span>
      <a class="btn btn-sm btn-light" href="<?php echo rtrim(BASE_URL,'/'); ?>/auth/logout.php">Logout</a>
    <?php endif; ?>
  </div>
</nav>


<div class="sidebar">
  <ul class="sidebar-menu list-unstyled m-0 p-0">
    <li><a href="<?php echo rtrim(BASE_URL, '/'); ?>/index.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="<?php echo rtrim(BASE_URL, '/'); ?>/products/index.php"><i class="bi bi-box-seam"></i> Products</a></li>
    <li><a href="<?php echo rtrim(BASE_URL, '/'); ?>/stock/index.php"><i class="bi bi-clipboard-data"></i> Stock</a></li>
    <li><a href="<?php echo rtrim(BASE_URL, '/'); ?>/orders/purchase_orders.php"><i class="bi bi-cart-plus"></i> Purchase Orders</a></li>
    <li><a href="<?php echo rtrim(BASE_URL, '/'); ?>/orders/sales_orders.php"><i class="bi bi-cart-check"></i> Sales Orders</a></li>
    <li><a href="<?php echo rtrim(BASE_URL, '/'); ?>/reports/stock_report.php"><i class="bi bi-graph-up"></i> Reports</a></li>
    <?php if (has_permission('manager')): ?>
      <li><a href="<?php echo rtrim(BASE_URL, '/'); ?>/admin/users.php"><i class="bi bi-person-gear"></i> User Mgmt</a></li>
    <?php endif; ?>
  </ul>
</div>

<div class="main-content">
