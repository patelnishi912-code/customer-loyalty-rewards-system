<?php require __DIR__ . '/../includes/auth.php';
header('Content-Type: application/json');
$u = current_user();
if (!$u || $u['role'] !== 'customer' || $_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(403); exit(json_encode(['ok' => false, 'message' => 'Please log in as a customer.'])); }
[$ok, $msg] = redeem_reward((int)$u['id'], (int)($_POST['reward_id'] ?? 0));
$s = db()->prepare('SELECT points FROM customers WHERE id=?'); $s->execute([$u['id']]);
echo json_encode(['ok' => $ok, 'message' => $msg, 'balance' => (int)$s->fetchColumn()]);
