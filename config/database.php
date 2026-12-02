<?php
declare(strict_types=1);

function env(string $k, string $d = ''): string {
    static $e = null;
    if ($e === null) {
        $e = [];
        $f = __DIR__ . '/../.env';
        if (is_file($f)) {
            foreach (file($f, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l) {
                $l = trim($l);
                if ($l === '' || $l[0] === '#' || !str_contains($l, '=')) continue;
                [$a, $b] = explode('=', $l, 2);
                $e[trim($a)] = trim($b);
            }
        }
    }
    return $e[$k] ?? $d;
}

// URL path where the app lives, e.g. /customer-loyalty-rewards (empty if at web root)
define('BASE', rtrim(env('BASE_URL', '/customer-loyalty-rewards'), '/'));

function db(): PDO {
    static $p = null;
    if (!$p) {
        $p = new PDO(
            'mysql:host=' . env('DB_HOST', 'localhost') . ';dbname=' . env('DB_NAME', 'loyalty_rewards') . ';charset=utf8mb4',
            env('DB_USER', 'root'), env('DB_PASS', ''),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
        );
    }
    return $p;
}
