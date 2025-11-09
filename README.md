# Simple Shop (XAMPP-ready)

This is a minimal online shop project using PHP, MySQL, HTML, JavaScript (Bootstrap).  
It includes: registration with **email verification**, and **password reset** (link + OTP).

## What's inside
- PHP code (uses PDO with prepared statements)
- Email verification & password reset (uses PHPMailer if installed; falls back to `mail()`)
- Database schema: `database.sql`
- Sample products and users

## How to install
1. Put the `shop_project` folder into `C:\xampp\htdocs\` (Windows) or `/opt/lampp/htdocs/`.
2. Start Apache & MySQL from XAMPP control panel.
3. Import `database.sql` using phpMyAdmin or CLI:
   - phpMyAdmin -> Import -> choose `database.sql`
   - or `mysql -u root < database.sql`
4. Configure database and email in `includes/config.php`.
   - For Gmail SMTP, generate an App Password and set `SMTP_USER` and `SMTP_PASS`.
5. (Recommended) Install PHPMailer via Composer to use SMTP:
   - `cd shop_project`
   - `composer require phpmailer/phpmailer`
   This will create `vendor/` and autoload; the project will then send emails via SMTP.
6. Visit `http://localhost/shop_project/index.php`.

## Notes
- The code references PHPMailer but **PHPMailer is not bundled** in this ZIP to keep size small.
  Install via Composer or paste the library into `vendor/`.
- Default sample admin: `admin@example.com` (password in SQL). Replace passwords if needed.
- For production: enable HTTPS, secure session cookies, and harden config.

## Password reset options supported
- Reset by **Link** (token in email)
- Reset by **OTP** (6-digit code sent in same email)

If you want me to bundle PHPMailer inside the ZIP (or change UI style or include more products), tell me and I'll regenerate the zip.
