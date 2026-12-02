<?php require __DIR__ . '/../includes/auth.php';
$role = ($_REQUEST['role'] ?? 'customer') === 'admin' ? 'admin' : 'customer';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $table = $role === 'admin' ? 'admins' : 'customers';   // fixed whitelist
    $s = db()->prepare("SELECT * FROM $table WHERE email=?");
    $s->execute([strtolower(trim($_POST['email'] ?? ''))]);
    $u = $s->fetch();
    if (!$u || !password_verify($_POST['password'] ?? '', $u['password_hash'])) $err = 'Wrong email or password.';
    elseif (($u['status'] ?? 'active') === 'blocked') $err = 'Your account has been blocked. Contact the factory.';
    else {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$u['id'];
        $_SESSION['role'] = $role;
        go($role === 'admin' ? '/admin/dashboard.php' : '/customer/dashboard.php');
    }
}
page_header(ucfirst($role) . ' login'); ?>
<div class="card mx-auto" style="max-width:440px"><div class="card-body">
<h1 class="h3"><?= $role === 'admin' ? 'Admin' : 'Customer' ?> login</h1>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><input type="hidden" name="role" value="<?= e($role) ?>">
<label class="form-label mt-2">Email</label><input class="form-control" type="email" name="email" required>
<label class="form-label mt-2">Password</label><input class="form-control" type="password" name="password" required>
<button class="btn btn-primary mt-3">Login</button></form>
<p class="small mt-3 mb-0"><?php if ($role === 'admin'): ?><a href="?role=customer">Customer login</a><?php else: ?><a href="?role=admin">Admin login</a> · <a href="register.php">Register</a><?php endif; ?></p>
</div></div>
<?php page_footer();
