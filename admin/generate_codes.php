<?php require __DIR__ . '/../includes/auth.php';
require_admin();
$products = db()->query('SELECT * FROM products ORDER BY name')->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = (int)($_POST['product_id'] ?? 0); $n = (int)($_POST['qty'] ?? 0);
    if ($pid < 1 || $n < 1 || $n > 1000) { flash('Choose a product and a quantity from 1 to 1000.', 'danger'); go('/admin/generate_codes.php'); }
    $batch = strtoupper(bin2hex(random_bytes(4)));
    $ins = db()->prepare('INSERT IGNORE INTO product_codes (code,product_id,batch) VALUES (?,?,?)');
    $made = 0;
    db()->beginTransaction();
    while ($made < $n) {
        $ins->execute([strtoupper(bin2hex(random_bytes(8))), $pid, $batch]);   // 64 bits from a CSPRNG
        $made += $ins->rowCount();
    }
    db()->commit();
    flash("Generated $made unique codes in batch $batch.");
    go('/admin/generate_codes.php?batch=' . $batch);
}
$batch = preg_replace('/[^A-Z0-9]/', '', strtoupper($_GET['batch'] ?? ''));
if (isset($_GET['csv']) && $batch !== '') {
    header('Content-Type: text/csv'); header("Content-Disposition: attachment; filename=batch-$batch.csv");
    echo "code,product\n";
    $s = db()->prepare('SELECT c.code, p.name FROM product_codes c JOIN products p ON p.id=c.product_id WHERE c.batch=?'); $s->execute([$batch]);
    foreach ($s as $r) echo $r['code'] . ',"' . str_replace('"', '""', $r['name']) . "\"\n";
    exit;
}
$batches = db()->query("SELECT c.batch, p.name, COUNT(*) total, SUM(c.status='used') used, MIN(c.created_at) created FROM product_codes c JOIN products p ON p.id=c.product_id GROUP BY c.batch, p.name ORDER BY created DESC LIMIT 20")->fetchAll();
$codes = [];
if ($batch !== '') { $s = db()->prepare('SELECT code, status FROM product_codes WHERE batch=? ORDER BY id LIMIT 1000'); $s->execute([$batch]); $codes = $s->fetchAll(); }
page_header('Generate QR codes'); ?>
<h1 class="h3 noprint">Generate unique QR codes</h1>
<div class="card mb-4 noprint"><div class="card-body"><form method="post" class="row g-2"><?= csrf_field() ?>
<div class="col-md-5"><select class="form-select" name="product_id"><?php foreach ($products as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?> (<?= (int)$p['points'] ?> pts)</option><?php endforeach; ?></select></div>
<div class="col-md-4"><input class="form-control" name="qty" type="number" min="1" max="1000" value="10" title="Number of boxes (max 1000 per batch)"></div>
<div class="col-md-3"><button class="btn btn-primary w-100">Generate</button></div></form></div></div>
<?php if ($codes): ?>
<h2 class="h5">Batch <?= e($batch) ?> (<?= count($codes) ?> codes)</h2>
<p class="noprint"><a class="btn btn-outline-primary" href="?batch=<?= e($batch) ?>&amp;csv=1">Download CSV</a> <button class="btn btn-outline-secondary" onclick="window.print()">Print labels</button></p>
<div class="qrs"><?php foreach ($codes as $c): ?><div><span class="q" data-code="<?= e($c['code']) ?>"></span><br><?= e($c['code']) ?><br><small><?= e($c['status']) ?></small></div><?php endforeach; ?></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>document.querySelectorAll('.q').forEach(el => new QRCode(el, {text: el.dataset.code, width: 120, height: 120}));</script>
<?php endif; ?>
<h2 class="h5 mt-4 noprint">Recent batches</h2>
<table class="table table-striped bg-white noprint"><tr><th>Batch</th><th>Product</th><th>Codes</th><th>Used</th><th>Created</th></tr>
<?php foreach ($batches as $b): ?><tr><td><a href="?batch=<?= e($b['batch']) ?>"><?= e($b['batch']) ?></a></td><td><?= e($b['name']) ?></td><td><?= (int)$b['total'] ?></td><td><?= (int)$b['used'] ?></td><td><?= e($b['created']) ?></td></tr><?php endforeach; ?></table>
<?php page_footer();
