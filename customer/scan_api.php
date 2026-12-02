<?php require __DIR__ . '/../includes/auth.php';
header('Content-Type: application/json');
$u = current_user();
if (!$u || $u['role'] !== 'customer' || $_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(403); exit(json_encode(['ok' => false, 'message' => 'Please log in as a customer.'])); }
[$ok, $msg, $pts] = scan_code((int)$u['id'], (string)($_POST['code'] ?? ''));
$s = db()->prepare('SELECT points FROM customers WHERE id=?'); $s->execute([$u['id']]);
echo json_encode(['ok' => $ok, 'message' => $msg, 'balance' => (int)$s->fetchColumn()]);
