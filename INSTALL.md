# IMS Installation Guide (Local)

## 1. Prerequisites
- Apache (XAMPP/WAMP/MAMP) or Nginx
- PHP 8.0+ with mysqli, json, mbstring
- MySQL 8.0+ (or MariaDB 10.5+)
- phpMyAdmin (optional)

## 2. Project Files
Copy the whole `ims-system` folder to your web root:
- Windows (XAMPP): C:\xampp\htdocs\ims-system
- Linux/macOS: /var/www/html/ims-system

Ensure this structure:
ims-system/
├── index.php
├── .htaccess
├── config/
├── database/
├── classes/
├── assets/
├── includes/
├── auth/
├── products/
├── stock/
├── orders/
├── reports/
├── ajax/
└── docs/


## 3. Database Setup
Option A: phpMyAdmin
1) Create DB `ims_system` (utf8mb4_unicode_ci).
2) Import database/schema.sql.
3) Import database/sample_data.sql.

Option B: Command line

mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS ims_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p ims_system < /full/path/to/ims-system/database/schema.sql
mysql -u root -p ims_system < /full/path/to/ims-system/database/sample_data.sql


## 4. Configure DB Connection
Edit `config/database.php` with your credentials.

## 5. Start Services
Start Apache & MySQL (XAMPP control panel or system services).
Open http://localhost/ims-system/

## 6. Log In (seeded users)
- admin / password
- manager / password
- staff1 / password
- viewer / password

## 7. Troubleshooting
- Directory listing shown:
  - Ensure `.htaccess` exists at project root.
  - Apache AllowOverride All is enabled for web root.
  - `index.php` present at project root.

- phpMyAdmin SQL “SOURCE” error:
  - Use phpMyAdmin Import tab, not SQL tab.
  - Or import via CLI using `< file.sql`.

- Database connection errors:
  - Check `config/database.php`.
  - Ensure MySQL is running.

- White page:
  - In `config/config.php`: `error_reporting(E_ALL); ini_set('display_errors',1);`

## 8. Optional: Generate UML Diagrams
Use PlantUML with docs/uml/*.puml files to export PNG/SVG.

