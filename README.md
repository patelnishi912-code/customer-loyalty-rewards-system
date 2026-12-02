# Customer Loyalty Rewards System

## Description
A PHP/MySQL web application for a factory that sells boxed products. Each box contains a unique one-time QR code. Customers scan it to earn reward points and redeem points for rewards. The factory owner manages everything from an admin panel.

## Features
**Customer panel:** register, login/logout, dashboard, scan QR (camera) or type the code, earn points, view balance, transaction and reward history, redeem rewards (coupon code), profile.
**Admin panel:** login, dashboard, manage customers (block/unblock), manage products and points per box, generate unique QR codes (print/CSV), manage rewards, view redemptions and redeemed codes, fraud monitoring, reports.

## Technology stack
PHP 8.1+ (PDO), MySQL/MariaDB, HTML, CSS, Bootstrap 5, JavaScript with AJAX (`fetch`), `html5-qrcode` (scanning), `qrcodejs` (QR image generation), XAMPP. Bootstrap and the two QR libraries load from a CDN, so an internet connection is needed.

## Installation (XAMPP on Windows)
1. Install XAMPP; in the Control Panel start **Apache** and **MySQL**.
2. Put this folder at `C:\xampp\htdocs\customer-loyalty-rewards` (so `index.php` is directly inside it).
3. Open http://localhost/phpmyadmin → **Import** → choose `database/loyalty_rewards.sql` → **Go**.
4. Copy `.env.example` to `.env` (defaults work for a standard XAMPP install).
5. Create the admin account in Command Prompt:
   ```
   cd C:\xampp\htdocs\customer-loyalty-rewards
   C:\xampp\php\php.exe create_admin.php "Owner" owner@example.com YourStrongPassword
   ```
6. Open http://localhost/customer-loyalty-rewards/

## How to use
Admin login → Products → QR Codes (generate and print) → customer registers → Scan QR → points → Redeem.
Camera scanning works on localhost or HTTPS; typing the code always works.

## Deployed link
_Add here if deployed._
