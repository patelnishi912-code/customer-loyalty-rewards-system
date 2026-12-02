<?php require __DIR__ . '/../includes/auth.php';
require_admin();
$byProduct = db()->query("SELECT p.name, COUNT(c.id) generated, COALESCE(SUM(c.status='used'),0) used, COALESCE(SUM(c.status='used'),0)*p.points pts
  FROM products p LEFT JOIN product_codes c ON c.product_id=p.id GROUP BY p.id")->fetchAll();
$top = db()->query("SELECT c.name, c.email, COUNT(t.id) scans, c.points FROM customers c JOIN point_transactions t ON t.customer_id=c.id AND t.type='earn' GROUP BY c.id ORDER BY scans DESC LIMIT 10")->fetchAll();
$daily = db()->query("SELECT DATE(used_at) d, COUNT(*) n FROM product_codes WHERE status='used' AND used_at > NOW() - INTERVAL 7 DAY GROUP BY d ORDER BY d")->fetchAll();
$byReward = db()->query('SELECT r.name, COUNT(d.id) n FROM rewards r LEFT JOIN redemptions d ON d.reward_id=r.id GROUP BY r.id ORDER BY n DESC')->fetchAll();
page_header('Reports'); ?>
<h1 class="h3">Reports &amp; analytics</h1>
<h2 class="h5">Activity by product</h2>
<table class="table table-striped bg-white"><tr><th>Product</th><th>QR generated</th><th>Scanned</th><th>Points given</th></tr>
<?php foreach ($byProduct as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= (int)$r['generated'] ?></td><td><?= (int)$r['used'] ?></td><td><?= (int)$r['pts'] ?></td></tr><?php endforeach; ?></table>
<h2 class="h5 mt-4">Most engaged customers</h2>
<table class="table table-striped bg-white"><tr><th>Name</th><th>Email</th><th>Scans</th><th>Balance</th></tr>
<?php foreach ($top as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= (int)$r['scans'] ?></td><td><?= (int)$r['points'] ?></td></tr><?php endforeach;
if (!$top) echo '<tr><td colspan="4">No scans yet.</td></tr>'; ?></table>
<h2 class="h5 mt-4">Successful scans – last 7 days</h2>
<table class="table table-striped bg-white"><tr><th>Date</th><th>Scans</th></tr>
<?php foreach ($daily as $r): ?><tr><td><?= e($r['d']) ?></td><td><?= (int)$r['n'] ?></td></tr><?php endforeach;
if (!$daily) echo '<tr><td colspan="2">No scans in the last 7 days.</td></tr>'; ?></table>
<h2 class="h5 mt-4">Rewards redeemed</h2>
<table class="table table-striped bg-white"><tr><th>Reward</th><th>Times redeemed</th></tr>
<?php foreach ($byReward as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= (int)$r['n'] ?></td></tr><?php endforeach; ?></table>
<?php page_footer();
