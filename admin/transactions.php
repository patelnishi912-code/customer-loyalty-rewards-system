<?php require __DIR__ . '/../includes/auth.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    db()->prepare("UPDATE redemptions SET status='fulfilled' WHERE id=?")->execute([(int)($_POST['id'] ?? 0)]);
    flash('Marked as fulfilled.'); go('/admin/transactions.php');
}
$red = db()->query('SELECT d.*, c.name cname, c.email, r.name rname FROM redemptions d JOIN customers c ON c.id=d.customer_id JOIN rewards r ON r.id=d.reward_id ORDER BY d.id DESC LIMIT 200')->fetchAll();
$used = db()->query("SELECT q.code, q.used_at, p.name pname, c.name cname FROM product_codes q JOIN products p ON p.id=q.product_id JOIN customers c ON c.id=q.used_by WHERE q.status='used' ORDER BY q.used_at DESC LIMIT 100")->fetchAll();
page_header('Transactions'); ?>
<h1 class="h3">Redemptions &amp; redeemed codes</h1>
<h2 class="h5">Reward coupons</h2>
<div class="table-responsive"><table class="table table-striped bg-white"><tr><th>Date</th><th>Customer</th><th>Reward</th><th>Points</th><th>Coupon</th><th>Status</th><th></th></tr>
<?php foreach ($red as $r): ?><tr><td><?= e($r['created_at']) ?></td><td><?= e($r['cname']) ?><br><small><?= e($r['email']) ?></small></td><td><?= e($r['rname']) ?></td><td><?= (int)$r['points_spent'] ?></td><td><?= e($r['coupon_code']) ?></td><td><?= e($r['status']) ?></td>
<td><?php if ($r['status'] === 'issued'): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-success">Mark fulfilled</button></form><?php endif; ?></td></tr><?php endforeach;
if (!$red) echo '<tr><td colspan="7">No redemptions yet.</td></tr>'; ?></table></div>
<h2 class="h5 mt-4">Redeemed product codes (latest 100)</h2>
<table class="table table-striped bg-white"><tr><th>Used at</th><th>Code</th><th>Product</th><th>Customer</th></tr>
<?php foreach ($used as $r): ?><tr><td><?= e($r['used_at']) ?></td><td><?= e($r['code']) ?></td><td><?= e($r['pname']) ?></td><td><?= e($r['cname']) ?></td></tr><?php endforeach;
if (!$used) echo '<tr><td colspan="4">No codes redeemed yet.</td></tr>'; ?></table>
<?php page_footer();
