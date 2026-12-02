<?php require __DIR__ . '/../includes/auth.php';
$u = require_customer();
$s = db()->prepare('SELECT * FROM point_transactions WHERE customer_id=? ORDER BY id DESC LIMIT 5'); $s->execute([$u['id']]);
$tx = $s->fetchAll();
page_header('Dashboard'); ?>
<h1 class="h3">Hello, <?= e($u['name']) ?></h1>
<div class="card mb-4"><div class="card-body">
  <div>My reward points</div><div class="big-points"><?= (int)$u['points'] ?></div>
  <a class="btn btn-primary" href="<?= BASE ?>/customer/scan_qr.php">Scan a QR code</a>
  <a class="btn btn-outline-secondary" href="<?= BASE ?>/customer/redeem_rewards.php">Redeem rewards</a>
</div></div>
<h2 class="h5">Recent activity</h2>
<table class="table table-striped bg-white"><tr><th>Date</th><th>Description</th><th>Points</th></tr>
<?php foreach ($tx as $t): ?><tr><td><?= e($t['created_at']) ?></td><td><?= e($t['description']) ?></td><td><?= (int)$t['points'] > 0 ? '+' : '' ?><?= (int)$t['points'] ?></td></tr><?php endforeach;
if (!$tx) echo '<tr><td colspan="3">No activity yet.</td></tr>'; ?></table>
<?php page_footer();
