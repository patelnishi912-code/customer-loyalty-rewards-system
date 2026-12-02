# Architecture

## Stack and reasons
- **PHP 8 + PDO** – runs on XAMPP; prepared statements prevent SQL injection.
- **MySQL (InnoDB)** – transactions and row locks make one-time redemption safe.
- **Bootstrap 5** – responsive layout for phones and desktops.
- **JavaScript + AJAX (fetch)** – scanning and redeeming update the page without reloading; all business rules stay in PHP.
- **html5-qrcode / qrcodejs** – camera scanning and QR image rendering.

## System diagram
```
Browser (customer / admin)
  |  Bootstrap pages, html5-qrcode scanner, fetch() AJAX calls
  v
PHP: auth/ customer/ admin/   (customer/scan_api.php, redeem_api.php return JSON)
  |  includes/auth.php: sessions, CSRF, role guards
  |  includes/functions.php: scan_code(), redeem_reward()
  v
MySQL database loyalty_rewards
```

## Database
| Table | Purpose |
|---|---|
| admins | Admin login details |
| customers | Customer details, points balance, status active/blocked |
| products | Product name, price, points per box |
| product_codes | Unique codes: product, batch, status unused/used, used_by, used_at |
| point_transactions | Ledger of points earned (+) and redeemed (−) |
| rewards | Reward catalogue and point cost |
| redemptions | Coupons issued and fulfilment status |
| fraud_logs | Invalid, duplicate and rate-limited scan attempts with IP and time |

## QR verification flow (`scan_code`)
1. Rate limit: 5 failures in 10 minutes → reject.
2. Format check, then `BEGIN` and `SELECT ... FOR UPDATE` on the code row.
3. `UPDATE product_codes SET status='used' ... WHERE id=? AND status='unused'`; zero rows changed → "already used" and a fraud log entry.
4. Add points, insert a `point_transactions` row, `COMMIT`.
Two simultaneous scans of one code cannot both succeed. Redeeming uses `UPDATE customers SET points=points-? WHERE points>=?` so balances cannot go negative.

## Security
`password_hash`/`password_verify`, session ID regeneration at login, CSRF token on every POST (including AJAX), output escaping, prepared statements, role checks on every admin and customer page, blocked customers cannot log in, secrets kept in `.env` (git-ignored).
