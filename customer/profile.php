<?php require __DIR__ . '/../includes/auth.php';
$u = require_customer();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name === '' || strlen($name) > 100) { flash('Enter a valid name.', 'danger'); go('/customer/profile.php'); }
    $pw = $_POST['password'] ?? '';
    if ($pw !== '' && strlen($pw) < 8) { flash('Password must be at least 8 characters.', 'danger'); go('/customer/profile.php'); }
    db()->prepare('UPDATE customers SET name=? WHERE id=?')->execute([$name, $u['id']]);
    if ($pw !== '') db()->prepare('UPDATE customers SET password_hash=? WHERE id=?')->execute([password_hash($pw, PASSWORD_DEFAULT), $u['id']]);
    flash('Profile updated.'); go('/customer/profile.php');
}
page_header('Profile'); ?>
<div class="card" style="max-width:440px"><div class="card-body"><h1 class="h3">My profile</h1>
<form method="post"><?= csrf_field() ?>
<label class="form-label mt-2">Name</label><input class="form-control" name="name" value="<?= e($u['name']) ?>" required>
<label class="form-label mt-2">Email (cannot be changed)</label><input class="form-control" value="<?= e($u['email']) ?>" disabled>
<label class="form-label mt-2">New password (leave blank to keep)</label><input class="form-control" type="password" name="password">
<button class="btn btn-primary mt-3">Save</button></form></div></div>
<?php page_footer();
