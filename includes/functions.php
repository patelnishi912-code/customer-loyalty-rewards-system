<?php
/** Server-side QR verification. Returns [bool success, string message, int pointsAwarded]. */
function scan_code(int $cid, string $raw): array {
    $pdo = db();
    $code = strtoupper(trim($raw));
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $fraud = function (string $reason) use ($pdo, $cid, $code, $ip) {
        $pdo->prepare('INSERT INTO fraud_logs (customer_id,code_entered,reason,ip) VALUES (?,?,?,?)')
            ->execute([$cid, substr($code, 0, 64), $reason, $ip]);
    };
    // Rate limit: max 5 failed attempts in 10 minutes
    $s = $pdo->prepare('SELECT COUNT(*) FROM fraud_logs WHERE customer_id=? AND created_at > NOW() - INTERVAL 10 MINUTE');
    $s->execute([$cid]);
    if ((int)$s->fetchColumn() >= 5) { $fraud('rate_limited'); return [false, 'Too many failed attempts. Please wait 10 minutes.', 0]; }
    if (!preg_match('/^[A-Z0-9]{8,32}$/', $code)) { $fraud('invalid'); return [false, 'Invalid code format.', 0]; }

    $pdo->beginTransaction();
    try {
        $q = $pdo->prepare('SELECT c.id, c.status, p.points, p.name FROM product_codes c JOIN products p ON p.id=c.product_id WHERE c.code=? FOR UPDATE');
        $q->execute([$code]);
        $row = $q->fetch();
        if (!$row) { $pdo->rollBack(); $fraud('invalid'); return [false, 'Invalid QR code.', 0]; }
        // Atomic one-time claim: succeeds only if the code is still unused
        $c = $pdo->prepare("UPDATE product_codes SET status='used', used_by=?, used_at=NOW() WHERE id=? AND status='unused'");
        $c->execute([$cid, $row['id']]);
        if ($c->rowCount() !== 1) { $pdo->rollBack(); $fraud('already_used'); return [false, 'This code has already been used.', 0]; }
        $pdo->prepare('UPDATE customers SET points=points+? WHERE id=?')->execute([$row['points'], $cid]);
        $pdo->prepare("INSERT INTO point_transactions (customer_id,type,points,description,product_code_id) VALUES (?,'earn',?,?,?)")
            ->execute([$cid, $row['points'], 'Scanned ' . $row['name'], $row['id']]);
        $pdo->commit();
        return [true, "Success! You earned {$row['points']} points for {$row['name']}.", (int)$row['points']];
    } catch (Throwable $t) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        return [false, 'Something went wrong. Please try again.', 0];
    }
}

/** Redeem a reward atomically. Returns [bool, string]. */
function redeem_reward(int $cid, int $rid): array {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $r = $pdo->prepare('SELECT * FROM rewards WHERE id=? AND active=1');
        $r->execute([$rid]);
        $rw = $r->fetch();
        if (!$rw) { $pdo->rollBack(); return [false, 'Reward not available.']; }
        $u = $pdo->prepare('UPDATE customers SET points=points-? WHERE id=? AND points>=?');
        $u->execute([$rw['points_cost'], $cid, $rw['points_cost']]);
        if ($u->rowCount() !== 1) { $pdo->rollBack(); return [false, 'Not enough points.']; }
        $coupon = 'RW-' . strtoupper(bin2hex(random_bytes(4)));
        $pdo->prepare('INSERT INTO redemptions (customer_id,reward_id,points_spent,coupon_code) VALUES (?,?,?,?)')
            ->execute([$cid, $rid, $rw['points_cost'], $coupon]);
        $pdo->prepare("INSERT INTO point_transactions (customer_id,type,points,description) VALUES (?,'redeem',?,?)")
            ->execute([$cid, -$rw['points_cost'], 'Redeemed ' . $rw['name']]);
        $pdo->commit();
        return [true, "Redeemed {$rw['name']}! Your coupon code: $coupon"];
    } catch (Throwable $t) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        return [false, 'Something went wrong. Please try again.'];
    }
}
