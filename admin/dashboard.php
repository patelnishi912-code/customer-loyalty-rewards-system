<?php require __DIR__ . '/../includes/auth.php';
require_admin();
$q = fn($sql) => (int)db()->query($sql)->fetchColumn();
$stats = [
  'Total customers' => $q("SELECT COUNT(*) FROM customers"),
  'QR scans (successful)' => $q("SELECT COUNT(*) FROM product_codes WHERE status='used'"),
  'Points distributed' => $q("SELECT COALESCE(SUM(points),0) FROM point_transactions WHERE type='earn'"),
  'Rewards redeemed' => $q("SELECT COUNT(*) FROM redemptions"),
  'QR codes generated' => $q("SELECT COUNT(*) FROM product_codes"),
  'Suspicious attempts' => $q("SELECT COUNT(*) FROM fraud_logs"),
];
page_header('Admin dashboard'); ?>
<h1 class="h3">Factory dashboard</h1>
<div class="row g-3 mb-4">
<?php foreach ($stats as $k => $v): ?><div class="col-6 col-md-4"><div class="card"><div class="card-body"><div class="display-6 text-primary"><?= $v ?></div><?= e($k) ?></div></div></div><?php endforeach; ?>
</div>
<a class="btn btn-primary" href="<?= BASE ?>/admin/generate_codes.php">Generate QR codes</a>
<a class="btn btn-outline-secondary" href="<?= BASE ?>/admin/reports.php">View reports</a>
<a class="btn btn-outline-danger" href="<?= BASE ?>/admin/fraud.php">Fraud monitoring</a>
<?php page_footer();
