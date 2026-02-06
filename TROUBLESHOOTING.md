# GPCET Website - Troubleshooting Guide

## 📋 Table of Contents

1. [Common Issues](#common-issues)
2. [Installation Problems](#installation-problems)
3. [Database Issues](#database-issues)
4. [Admin Panel Problems](#admin-panel-problems)
5. [Frontend Issues](#frontend-issues)
6. [Performance Problems](#performance-problems)
7. [Security Issues](#security-issues)
8. [File Upload Problems](#file-upload-problems)
9. [Email Issues](#email-issues)
10. [Debugging Tools](#debugging-tools)

## 🔧 Common Issues

### Website Not Loading

#### Symptoms
- Blank white page
- "This site can't be reached" error
- 500 Internal Server Error

#### Diagnosis Steps
1. **Check Web Server Status**
   ```bash
   # Apache
   sudo systemctl status apache2
   
   # Nginx
   sudo systemctl status nginx
   
   # XAMPP (Windows)
   # Check XAMPP Control Panel
   ```

2. **Check Error Logs**
   ```bash
   # Apache Error Log
   tail -f /var/log/apache2/error.log
   
   # PHP Error Log
   tail -f /var/log/php_errors.log
   
   # XAMPP Error Log
   # Check C:\xampp\apache\logs\error.log
   ```

3. **Verify File Permissions**
   ```bash
   # Linux/Mac
   ls -la /var/www/html/gpcet/
   
   # Should show proper permissions (755 for directories, 644 for files)
   ```

#### Solutions
1. **Restart Web Server**
   ```bash
   sudo systemctl restart apache2
   # or
   sudo systemctl restart nginx
   ```

2. **Fix File Permissions**
   ```bash
   sudo chown -R www-data:www-data /var/www/html/gpcet/
   sudo chmod -R 755 /var/www/html/gpcet/
   sudo chmod -R 777 /var/www/html/gpcet/uploads/
   ```

3. **Check .htaccess File**
   ```apache
   # Ensure .htaccess exists and is properly configured
   RewriteEngine On
   RewriteCond %{REQUEST_FILENAME} !-f
   RewriteCond %{REQUEST_FILENAME} !-d
   RewriteRule ^(.*)$ index.php [QSA,L]
   ```

### Page Not Found (404) Errors

#### Symptoms
- Admin pages return 404 errors
- API endpoints not accessible
- Static files not loading

#### Diagnosis
1. **Check File Paths**
   ```bash
   # Verify files exist
   ls -la admin/
   ls -la api/
   ```

2. **Check URL Rewriting**
   ```bash
   # Apache - ensure mod_rewrite is enabled
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

#### Solutions
1. **Verify File Structure**
   ```
   gpcet/
   ├── admin/
   │   ├── index.php
   │   ├── login.php
   │   └── ...
   ├── api/
   │   ├── news.php
   │   └── ...
   └── index.html
   ```

2. **Update Apache Configuration**
   ```apache
   # /etc/apache2/sites-available/000-default.conf
   <Directory /var/www/html>
       AllowOverride All
       Require all granted
   </Directory>
   ```

## 💾 Installation Problems

### Database Connection Failed

#### Error Messages
- "Connection error: SQLSTATE[HY000] [1045] Access denied"
- "Connection error: SQLSTATE[HY000] [2002] No such file or directory"

#### Diagnosis
1. **Check Database Service**
   ```bash
   # MySQL
   sudo systemctl status mysql
   
   # MariaDB
   sudo systemctl status mariadb
   
   # XAMPP
   # Check MySQL status in XAMPP Control Panel
   ```

2. **Test Database Connection**
   ```bash
   mysql -u root -p
   # Enter password and see if you can connect
   ```

3. **Verify Database Configuration**
   ```php
   // Check config/database.php
   private $host = 'localhost';
   private $db_name = 'engineering_college';
   private $username = 'root';
   private $password = 'your_password';
   ```

#### Solutions
1. **Start Database Service**
   ```bash
   sudo systemctl start mysql
   sudo systemctl enable mysql
   ```

2. **Create Database and User**
   ```sql
   mysql -u root -p
   CREATE DATABASE engineering_college;
   CREATE USER 'gpcet_user'@'localhost' IDENTIFIED BY 'secure_password';
   GRANT ALL PRIVILEGES ON engineering_college.* TO 'gpcet_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

3. **Update Configuration**
   ```php
   // config/database.php
   private $host = 'localhost';
   private $db_name = 'engineering_college';
   private $username = 'gpcet_user';
   private $password