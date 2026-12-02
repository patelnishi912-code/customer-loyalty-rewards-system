<?php require __DIR__ . '/../includes/auth.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    db()->prepare("UPDATE customers SET status='blocked' WHERE id=?")->execute([(int)($_POST['id'] ?? 0)]);
    flash('Customer blocked.'); go('/admin/fraud.php');
}
$flagged = db()->query("SELECT c.id, c.name, c.email, c.status, COUNT(*) bad FROM fraud_logs f JOIN customers c ON c.id=f.customer_id
  WHERE f.created_at > NOW() - INTERVAL 24 HOUR GROUP BY c.id HAVING bad >= 3 ORDER BY bad DESC")->fetchAll();
$log = db()->query('SELECT f.*, c.name FROM fraud_logs f JOIN customers c ON c.id=f.customer_id ORDER BY f.id DESC LIMIT 100')->fetchAll();
page_header('Fraud monitoring'); ?>
<h1 class="h3">Fraud monitoring</h1>
<h2 class="h5">Customers with 3+ failed or duplicate scans in 24 hours</h2>
<table class="table table-striped bg-white"><tr><th>Name</th><th>Email</th><th>Failed attempts</th><th>Status</th><th></th></tr>
<?php foreach ($flagged as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= (int)$r['bad'] ?></td><td><?= e($r['status']) ?></td>
<td><?php if ($r['status'] === 'active'): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-danger">Block</button></form><?php endif; ?></td></tr><?php endforeach;
if (!$flagged) echo '<tr><td colspan="5">None.</td></tr>'; ?></table>
<h2 class="h5 mt-4">Latest suspicious scans</h2>
<table class="table table-striped bg-white"><tr><th>Time</th><th>Customer</th><th>Code entered</th><th>Reason</th><th>IP</th></tr>
<?php foreach ($log as $r): ?><tr><td><?= e($r['created_at']) ?></td><td><?= e($r['name']) ?></td><td><?= e($r['code_entered']) ?></td><td><?= e($r['reason']) ?></td><td><?= e($r['ip']) ?></td></tr><?php endforeach;
if (!$log) echo '<tr><td colspan="5">No suspicious activity.</td></tr>'; ?></table>
<?php page_footer();
