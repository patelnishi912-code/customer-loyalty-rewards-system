<?php require __DIR__ . '/../includes/auth.php';
if (current_user()) go('/');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? '')); $pw = $_POST['password'] ?? '';
    if ($name === '' || strlen($name) > 100) $err = 'Please enter your name.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Please enter a valid email.';
    elseif (strlen($pw) < 8) $err = 'Password must be at least 8 characters.';
    else {
        $s = db()->prepare('SELECT id FROM customers WHERE email=?'); $s->execute([$email]);
        if ($s->fetch()) $err = 'That email is already registered.';
        else {
            db()->prepare('INSERT INTO customers (name,email,password_hash) VALUES (?,?,?)')
                ->execute([$name, $email, password_hash($pw, PASSWORD_DEFAULT)]);
            flash('Account created. Please log in.');
            go('/auth/login.php');
        }
    }
}
page_header('Register'); ?>
<div class="card mx-auto" style="max-width:440px"><div class="card-body">
<h1 class="h3">Customer registration</h1>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<label class="form-label mt-2">Name</label><input class="form-control" name="name" required value="<?= e($_POST['name'] ?? '') ?>">
<label class="form-label mt-2">Email</label><input class="form-control" type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
<label class="form-label mt-2">Password (min 8 characters)</label><input class="form-control" type="password" name="password" required>
<button class="btn btn-primary mt-3">Create account</button></form></div></div>
<?php page_footer();
