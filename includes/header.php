<?php
function page_header(string $title): void {
    $u = current_user(); $b = BASE; $f = flash(); ?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf" content="<?= csrf_token() ?>">
<title><?= e($title) ?> – Loyalty Rewards</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= $b ?>/assets/css/style.css">
</head><body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
 <div class="container">
  <a class="navbar-brand" href="<?= $b ?>/">🎁 Loyalty Rewards</a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nv"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nv">
   <ul class="navbar-nav me-auto">
   <?php
   if ($u && $u['role'] === 'admin') {
       $links = ['/admin/dashboard.php' => 'Dashboard', '/admin/customers.php' => 'Customers', '/admin/products.php' => 'Products',
                 '/admin/generate_codes.php' => 'QR Codes', '/admin/rewards.php' => 'Rewards', '/admin/transactions.php' => 'Transactions',
                 '/admin/fraud.php' => 'Fraud', '/admin/reports.php' => 'Reports'];
   } elseif ($u) {
       $links = ['/customer/dashboard.php' => 'Dashboard', '/customer/scan_qr.php' => 'Scan QR', '/customer/redeem_rewards.php' => 'Redeem',
                 '/customer/my_points.php' => 'My Points', '/customer/profile.php' => 'Profile'];
   } else { $links = []; }
   foreach ($links as $href => $label) echo '<li class="nav-item"><a class="nav-link" href="' . $b . $href . '">' . $label . '</a></li>';
   ?>
   </ul>
   <ul class="navbar-nav">
   <?php if ($u): ?><li class="nav-item"><a class="nav-link" href="<?= $b ?>/auth/logout.php">Logout (<?= e($u['name']) ?>)</a></li>
   <?php else: ?><li class="nav-item"><a class="nav-link" href="<?= $b ?>/auth/login.php">Login</a></li>
   <li class="nav-item"><a class="nav-link" href="<?= $b ?>/auth/register.php">Register</a></li><?php endif; ?>
   </ul>
  </div>
 </div>
</nav>
<main class="container pb-5">
<?php if ($f): ?><div class="alert alert-<?= e($f[0]) ?>"><?= e($f[1]) ?></div><?php endif;
}
