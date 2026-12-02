<?php require __DIR__ . '/../includes/auth.php';
$u = require_customer();
$tx = db()->prepare('SELECT * FROM point_transactions WHERE customer_id=? ORDER BY id DESC LIMIT 200'); $tx->execute([$u['id']]);
$rd = db()->prepare('SELECT d.*, r.name FROM redemptions d JOIN rewards r ON r.id=d.reward_id WHERE d.customer_id=? ORDER BY d.id DESC'); $rd->execute([$u['id']]);
page_header('My points'); ?>
<h1 class="h3">My points</h1>
<div class="card mb-4"><div class="card-body"><div>Current balance</div><div class="big-points"><?= (int)$u['points'] ?></div></div></div>
<h2 class="h5">Transaction history</h2>
<table class="table table-striped bg-white"><tr><th>Date</th><th>Description</th><th>Points</th></tr>
<?php $n = 0; foreach ($tx as $t): $n++; ?><tr><td><?= e($t['created_at']) ?></td><td><?= e($t['description']) ?></td><td><?= (int)$t['points'] > 0 ? '+' : '' ?><?= (int)$t['points'] ?></td></tr><?php endforeach;
if (!$n) echo '<tr><td colspan="3">Nothing yet.</td></tr>'; ?></table>
<h2 class="h5 mt-4">Reward history</h2>
<table class="table table-striped bg-white"><tr><th>Date</th><th>Reward</th><th>Coupon code</th><th>Status</th></tr>
<?php $n = 0; foreach ($rd as $r): $n++; ?><tr><td><?= e($r['created_at']) ?></td><td><?= e($r['name']) ?></td><td><?= e($r['coupon_code']) ?></td><td><?= e($r['status']) ?></td></tr><?php endforeach;
if (!$n) echo '<tr><td colspan="4">No rewards redeemed yet.</td></tr>'; ?></table>
<?php page_footer();
