# Test plan and results
Run each test yourself, then fill in Actual result and Pass/Fail. Do not record results you did not run.

| # | Test | Steps | Expected | Actual | Pass/Fail |
|---|---|---|---|---|---|
| 1 | Customer registration | Register with valid details | Account created, redirected to login | | |
| 2 | Duplicate email | Register the same email again | Error shown | | |
| 3 | Customer login | Valid credentials | Customer dashboard opens | | |
| 4 | Wrong password | Wrong password | "Wrong email or password" | | |
| 5 | Admin login | Admin credentials at Admin login | Admin dashboard opens | | |
| 6 | Generate codes | Admin generates 10 codes for a product | Batch listed with 10 unique QR codes | | |
| 7 | Scan valid code | Customer claims an unused code | Points credited, history entry added | | |
| 8 | Scan used code | Claim the same code again (also from a second account) | Rejected, no points | | |
| 9 | Scan invalid code | Enter `ABCDEFGH12345678` | Error displayed | | |
| 10 | Rate limit | Enter 6 wrong codes in a row | "Too many failed attempts" | | |
| 11 | Redeem with enough points | Redeem the 100-point reward with ≥100 points | Coupon code shown, balance reduced | | |
| 12 | Redeem without enough points | Redeem with too few points | Rejected, balance unchanged | | |
| 13 | Unauthorized admin access | Log in as customer, open /admin/dashboard.php | Redirected away (customer dashboard) | | |
| 14 | Not logged in | Open /customer/dashboard.php while logged out | Redirected to login | | |
| 15 | Block customer | Admin blocks a customer | That customer can no longer log in | | |
| 16 | Fraud monitoring | After tests 8–10 open Fraud page | Attempts listed | | |
| 17 | Admin sees redemptions | Open Transactions page | Coupon and used code visible | | |
