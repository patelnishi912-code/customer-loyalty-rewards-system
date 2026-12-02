<?php require __DIR__ . '/../includes/auth.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? '';
    if ($a === 'add') {
        $name = trim($_POST['name'] ?? ''); $cost = (int)($_POST['points_cost'] ?? 0);
        if ($name === '' || $cost < 1) flash('Enter a name and a cost of at least 1 point.', 'danger');
        else { db()->prepare('INSERT INTO rewards (name,description,points_cost) VALUES (?,?,?)')->execute([$name, trim($_POST['description'] ?? ''), $cost]); flash('Reward added.'); }
    } elseif ($a === 'toggle') {
        db()->prepare('UPDATE rewards SET active = 1 - active WHERE id=?')->execute([(int)($_POST['id'] ?? 0)]); flash('Reward updated.');
    }
    go('/admin/rewards.php');
}
$rows = db()->query('SELECT * FROM rewards ORDER BY points_cost')->fetchAll();
page_header('Rewards'); ?>
<h1 class="h3">Rewards &amp; coupons</h1>
<p>Points earned per box are set on the <a href="<?= BASE ?>/admin/products.php">Products</a> page.</p>
<div class="card mb-4"><div class="card-body"><form method="post" class="row g-2"><?= csrf_field() ?><input type="hidden" name="action" value="add">
<div class="col-md-4"><input class="form-control" name="name" placeholder="Reward name" required></div>
<div class="col-md-4"><input class="form-control" name="description" placeholder="Description"></div>
<div class="col-md-2"><input class="form-control" name="points_cost" type="number" min="1" value="100" title="Points required"></div>
<div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div></form></div></div>
<table class="table table-striped bg-white"><tr><th>Name</th><th>Description</th><th>Points</th><th>Active</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= e($r['description']) ?></td><td><?= (int)$r['points_cost'] ?></td><td><?= $r['active'] ? 'Yes' : 'No' ?></td>
<td><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-secondary" name="action" value="toggle"><?= $r['active'] ? 'Disable' : 'Enable' ?></button></form></td></tr><?php endforeach; ?></table>
<?php page_footer();
