<?php require __DIR__ . '/../includes/auth.php';
$u = require_customer();
$rewards = db()->query('SELECT * FROM rewards WHERE active=1 ORDER BY points_cost')->fetchAll();
page_header('Redeem rewards'); ?>
<h1 class="h3">Redeem rewards</h1>
<p>You have <b id="bal"><?= (int)$u['points'] ?></b> points.</p>
<div id="result" class="d-none"></div>
<div class="row g-3">
<?php foreach ($rewards as $r): ?>
  <div class="col-md-4"><div class="card h-100"><div class="card-body">
    <h5><?= e($r['name']) ?></h5><p class="text-muted"><?= e($r['description']) ?></p>
    <p><b><?= (int)$r['points_cost'] ?></b> points</p>
    <button class="btn btn-primary redeem" data-id="<?= (int)$r['id'] ?>" data-cost="<?= (int)$r['points_cost'] ?>">Redeem</button>
  </div></div></div>
<?php endforeach; if (!$rewards) echo '<p>No rewards available yet.</p>'; ?>
</div>
<script>
document.querySelectorAll('.redeem').forEach(btn => btn.onclick = async () => {
  if (!confirm('Redeem this reward?')) return;
  const res = document.getElementById('result');
  const r = await postJSON("<?= BASE ?>/customer/redeem_api.php", {reward_id: btn.dataset.id});
  res.classList.remove('d-none'); showAlert(res, r.ok, r.message);
  if (r.balance !== undefined) document.getElementById('bal').textContent = r.balance;
});
</script>
<?php page_footer();
