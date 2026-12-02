<?php require __DIR__ . '/../includes/auth.php';
$u = require_customer();
page_header('Scan QR'); ?>
<h1 class="h3">Scan product QR code</h1>
<div class="card"><div class="card-body">
  <p>Balance: <b id="bal"><?= (int)$u['points'] ?></b> points</p>
  <div id="result" class="d-none"></div>
  <div id="reader"></div>
  <p class="small text-muted text-center">Camera scanning needs HTTPS or localhost. You can also type the code printed inside the box.</p>
  <div class="input-group" style="max-width:420px">
    <input id="code" class="form-control" maxlength="32" placeholder="Enter product code" autocomplete="off" style="text-transform:uppercase">
    <button id="claim" class="btn btn-primary">Claim points</button>
  </div>
</div></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
<script>
const SCAN_URL = "<?= BASE ?>/customer/scan_api.php";
async function claim(code) {
  const res = document.getElementById('result');
  const r = await postJSON(SCAN_URL, {code: code});
  res.classList.remove('d-none'); showAlert(res, r.ok, r.message);
  if (r.balance !== undefined) document.getElementById('bal').textContent = r.balance;
  if (r.ok) document.getElementById('code').value = '';
}
document.getElementById('claim').onclick = () => { const c = document.getElementById('code').value.trim(); if (c) claim(c); };
if (window.Html5QrcodeScanner) {
  const sc = new Html5QrcodeScanner("reader", {fps: 10, qrbox: 220}, false);
  let busy = false;
  sc.render(async text => { if (busy) return; busy = true; await claim(text); setTimeout(() => busy = false, 3000); }, () => {});
}
</script>
<?php page_footer();
