<?php require __DIR__ . '/includes/auth.php';
$u = current_user();
if ($u) go($u['role'] === 'admin' ? '/admin/dashboard.php' : '/customer/dashboard.php');
page_header('Welcome'); ?>
<div class="text-center py-5 bg-white rounded shadow-sm">
  <h1>🎁 Customer Loyalty Rewards</h1>
  <p class="lead">Buy our products, scan the QR code inside the box, collect points and redeem rewards.</p>
  <a class="btn btn-primary" href="<?= BASE ?>/auth/register.php">Create account</a>
  <a class="btn btn-outline-secondary" href="<?= BASE ?>/auth/login.php">Customer login</a>
  <a class="btn btn-outline-dark" href="<?= BASE ?>/auth/login.php?role=admin">Admin login</a>
</div>
<?php page_footer();
