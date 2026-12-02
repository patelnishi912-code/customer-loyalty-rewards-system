<?php
// Command line only. Usage: php create_admin.php "Owner Name" owner@example.com StrongPassword123
require __DIR__ . '/config/database.php';
if (PHP_SAPI !== 'cli') { exit('CLI only'); }
if ($argc < 4) { exit("Usage: php create_admin.php \"Name\" email password\n"); }
[, $name, $email, $pass] = $argv;
db()->prepare('INSERT INTO admins (name,email,password_hash) VALUES (?,?,?)')
    ->execute([$name, strtolower($email), password_hash($pass, PASSWORD_DEFAULT)]);
echo "Admin created.\n";
