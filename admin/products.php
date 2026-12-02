<?php require __DIR__ . '/../includes/auth.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? ''); $price = (float)($_POST['price'] ?? 0); $pts = (int)($_POST['points'] ?? 0);
    try {
        if ($a === 'delete') {
            db()->prepare('DELETE FROM products WHERE id=?')->execute([(int)($_POST['id'] ?? 0)]);
            flash('Product deleted.');
        } elseif ($name === '' || $pts < 1 || $price < 0) {
            flash('Enter a name, price of 0 or more, and at least 1 point.', 'danger');
        } elseif ($a === 'add') {
            db()->prepare('INSERT INTO products (name,price,points) VALUES (?,?,?)')->execute([$name, $price, $pts]);
            flash('Product added.');
        } elseif ($a === 'update') {
            db()->prepare('UPDATE products SET name=?, price=?, points=? WHERE id=?')->execute([$name, $price, $pts, (int)($_POST['id'] ?? 0)]);
            flash('Product updated. New points apply to future scans only.');
        }
    } catch (PDOException $x) {
        flash('Cannot delete a product that already has QR codes.', 'danger');
    }
    go('/admin/products.php');
}
$rows = db()->query('SELECT * FROM products ORDER BY id')->fetchAll();
page_header('Products'); ?>
<h1 class="h3">Products &amp; reward points per box</h1>
<div class="card mb-4"><div class="card-body"><h2 class="h5">Add product</h2>
<form method="post" class="row g-2"><?= csrf_field() ?><input type="hidden" name="action" value="add">
<div class="col-md-5"><input class="form-control" name="name" placeholder="Product name" required></div>
<div class="col-md-3"><input class="form-control" name="price" type="number" step="0.01" min="0" placeholder="Price (₹)" value="0"></div>
<div class="col-md-2"><input class="form-control" name="points" type="number" min="1" value="10" title="Points per box"></div>
<div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div></form></div></div>
<div class="table-responsive"><table class="table bg-white align-middle"><tr><th>Name</th><th>Price (₹)</th><th>Points per box</th><th></th></tr>
<?php foreach ($rows as $r): $f = 'f' . (int)$r['id']; ?><tr>
<td><form id="<?= $f ?>" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"></form>
<input form="<?= $f ?>" class="form-control" name="name" value="<?= e($r['name']) ?>"></td>
<td><input form="<?= $f ?>" class="form-control" name="price" type="number" step="0.01" min="0" value="<?= e($r['price']) ?>"></td>
<td><input form="<?= $f ?>" class="form-control" name="points" type="number" min="1" value="<?= (int)$r['points'] ?>"></td>
<td class="text-nowrap"><button form="<?= $f ?>" class="btn btn-sm btn-primary" name="action" value="update">Save</button>
<button form="<?= $f ?>" class="btn btn-sm btn-danger" name="action" value="delete" onclick="return confirm('Delete this product?')">Delete</button></td></tr><?php endforeach; ?></table></div>
<?php page_footer();
