# Coffee House / YBT Digital Setup Guide

## Option 1: Automated Setup (Recommended)
1. Make sure Apache and MySQL are running in XAMPP Control Panel.
2. Open your browser and go to:
   [http://localhost/Coffe House/setup_db.php](http://localhost/Coffe%20House/setup_db.php)
3. This will automatically create the database, tables, and admin user.

## Option 2: Manual Setup via phpMyAdmin
1. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. Click the **Admin** button next to MySQL to open [phpMyAdmin](http://localhost/phpmyadmin).
3. Click **New** in the sidebar.
4. Enter Database Name: `ybt_digital` and click **Create**.
5. Click on the new `ybt_digital` database in the sidebar.
6. Click the **Import** tab at the top.
7. Click **Choose File** and select the file: `C:\xampp\htdocs\Coffe House\database.sql`.
8. Click **Import** (or "Go") at the bottom of the page.

## Default Login
- **Email**: `admin@ybt.com`
- **Password**: `admin123`
