# IMS - Inventory Management System

A PHP (MySQLi) web app for products, stock, purchase/sales orders, suppliers/customers, and reports.

## Requirements
- Apache/Nginx + PHP 8.0+ (mysqli, json, mbstring)
- MySQL 8.0+ or MariaDB 10.5+
- Browser (Chrome/Firefox)

## Install
1) Copy this project to your web root, e.g.:
   - Windows (XAMPP): C:\xampp\htdocs\ims-system
   - Linux/macOS: /var/www/html/ims-system

2) Create DB and import:
   - phpMyAdmin → create database `ims_system` (utf8mb4), Import → `database/schema.sql`, then `database/sample_data.sql`
   - OR CLI:
     ```
     mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS ims_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
     mysql -u root -p ims_system < /full/path/to/ims-system/database/schema.sql
     mysql -u root -p ims_system < /full/path/to/ims-system/database/sample_data.sql
     ```

3) Configure DB in `config/database.php` (host, user, pass, db name).

4) Start Apache & MySQL, then open:
   - http://localhost/ims-system/

## Login (seeded)
- Admin: admin / password
- Manager: manager / password
- Staff: staff1 / password
- Viewer: viewer / password

Change passwords after login.

## Main Sections
- Dashboard: index.php
- Products: products/index.php
- Stock: stock/index.php
- Orders: orders/purchase_orders.php, orders/sales_orders.php
- Reports: reports/stock_report.php, reports/movement_report.php
- Admin: admin/users.php (admin only)

## Notes
- .htaccess sets DirectoryIndex to index.php and disables directory listing.
- Error display can be enabled in `config/config.php` for development.
