# Shop Project - Backend Setup Complete ✅

## Setup Summary

The shop_project backend has been successfully configured and is ready to use!

### What Was Done:

1. ✅ **Database Setup**
   - Created `shopdb` database
   - Imported all tables: users, products, categories, orders, order_items, email_verifications, password_resets
   - Loaded 12 sample products across 4 categories
   - Created 2 test users (1 admin, 1 regular user)

2. ✅ **Configuration**
   - Updated `includes/config.php` with correct BASE_URL: `http://localhost/medico2/shop_project`
   - Database connection verified and working

3. ✅ **Dependencies**
   - Installed PHPMailer v6.9.1 for email functionality
   - Created custom autoloader in `vendor/autoload.php`

4. ✅ **Services**
   - Apache is running on port 80
   - MySQL is running and accessible

## Access the Application

### Frontend
Open your browser and visit:
```
http://localhost/medico2/shop_project/index.php
```

### Admin Panel
```
http://localhost/medico2/shop_project/admin/index.php
```

## Test Accounts

### Admin Account
- **Email:** admin@example.com
- **Password:** Check the hashed password in database or create new via register.php

### Regular User Account
- **Email:** user@example.com
- **Password:** Check the hashed password in database or create new via register.php

**Note:** Passwords are bcrypt hashed. You can register new accounts through the website.

## Database Info

- **Database Name:** shopdb
- **Host:** 127.0.0.1
- **User:** root
- **Password:** (blank - XAMPP default)

### Database Tables:
- `users` - User accounts (2 sample users)
- `products` - Product catalog (12 sample products)
- `categories` - Product categories (4 categories)
- `orders` - Customer orders
- `order_items` - Order line items
- `email_verifications` - Email verification tokens
- `password_resets` - Password reset tokens

## Features Available

✨ **User Features:**
- Registration with email verification
- Login/Logout
- Password reset (Link + OTP)
- Browse products by category
- Shopping cart
- Place orders

✨ **Admin Features:**
- Admin dashboard
- Product management
- Order management
- User management

## Email Configuration

Email functionality is set up with PHPMailer. To enable email sending:

1. Edit `includes/config.php`
2. Update these settings with your SMTP credentials:
   ```php
   define('SMTP_HOST','smtp.gmail.com');
   define('SMTP_USER','your-email@gmail.com');
   define('SMTP_PASS','your-app-password');
   ```

For Gmail, generate an [App Password](https://myaccount.google.com/apppasswords).

## Useful Commands

### Check Database Tables
```powershell
c:\xampp\mysql\bin\mysql.exe -u root -e "USE shopdb; SHOW TABLES;"
```

### View Products
```powershell
c:\xampp\mysql\bin\mysql.exe -u root -e "USE shopdb; SELECT id, name, price FROM products;"
```

### Check Apache Status
```powershell
netstat -ano | Select-String ":80"
```

### Restart XAMPP Services
Use XAMPP Control Panel to stop/start Apache and MySQL

## Next Steps

1. 🌐 Open `http://localhost/medico2/shop_project/index.php` in your browser
2. 📝 Register a new account to test functionality
3. 🛍️ Browse products and test the shopping cart
4. ⚙️ Configure email settings in `includes/config.php` if you need email features
5. 🎨 Customize the design in `assets/css/style.css`

## Troubleshooting

**If you can't access the site:**
- Ensure Apache is running in XAMPP Control Panel
- Check if another application is using port 80
- Verify the URL: `http://localhost/medico2/shop_project/index.php`

**Database connection errors:**
- Make sure MySQL is running in XAMPP Control Panel
- Verify credentials in `includes/config.php`

**Email not sending:**
- Update SMTP credentials in `includes/config.php`
- PHPMailer will fallback to PHP's `mail()` function if SMTP fails

---

**Status:** 🟢 Backend is fully configured and operational!
