<?php require __DIR__ . '/../includes/auth.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = ($_POST['action'] ?? '') === 'block' ? 'blocked' : 'active';
    db()->prepare('UPDATE customers SET status=? WHERE id=?')->execute([$st, (int)($_POST['id'] ?? 0)]);
    flash('Customer ' . $st . '.'); go('/admin/customers.php');
}
$rows = db()->query("SELECT c.*, (SELECT COUNT(*) FROM point_transactions t WHERE t.customer_id=c.id AND t.type='earn') scans FROM customers c ORDER BY id DESC")->fetchAll();
page_header('Customers'); ?>
<h1 class="h3">Customers</h1>
<div class="table-responsive"><table class="table table-striped bg-white"><tr><th>Name</th><th>Email</th><th>Points</th><th>Scans</th><th>Status</th><th>Joined</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= (int)$r['points'] ?></td><td><?= (int)$r['scans'] ?></td>
<td><span class="badge bg-<?= $r['status'] === 'active' ? 'success' : 'danger' ?>"><?= e($r['status']) ?></span></td><td><?= e($r['created_at']) ?></td>
<td><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
<?php if ($r['status'] === 'active'): ?><button class="btn btn-sm btn-danger" name="action" value="block">Block</button>
<?php else: ?><button class="btn btn-sm btn-success" name="action" value="unblock">Unblock</button><?php endif; ?></form></td></tr><?php endforeach;
if (!$rows) echo '<tr><td colspan="7">No customers yet.</td></tr>'; ?></table></div>
<?php page_footer();
