# GPCET Website - Installation Guide

## 📋 Table of Contents

1. [System Requirements](#system-requirements)
2. [Pre-Installation Checklist](#pre-installation-checklist)
3. [Installation Methods](#installation-methods)
4. [Database Setup](#database-setup)
5. [Configuration](#configuration)
6. [Initial Setup](#initial-setup)
7. [Verification](#verification)
8. [Troubleshooting](#troubleshooting)
9. [Post-Installation](#post-installation)

## 🖥️ System Requirements

### Minimum Requirements
- **PHP**: 7.4 or higher
- **MySQL**: 5.7 or higher (or MariaDB 10.2+)
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **Memory**: 512MB RAM minimum
- **Storage**: 1GB free disk space
- **Browser**: Modern browser (Chrome 90+, Firefox 88+, Safari 14+)

### Recommended Requirements
- **PHP**: 8.0 or higher
- **MySQL**: 8.0 or higher
- **Memory**: 1GB RAM or more
- **Storage**: 2GB free disk space
- **SSL Certificate**: For production deployment

### Required PHP Extensions
- `pdo_mysql` - Database connectivity
- `gd` - Image processing
- `fileinfo` - File type detection
- `json` - JSON handling
- `session` - Session management
- `mbstring` - Multi-byte string handling

## ✅ Pre-Installation Checklist

### Development Environment
- [ ] XAMPP/WAMP/MAMP installed (for local development)
- [ ] PHP and MySQL services running
- [ ] Web browser available
- [ ] Text editor/IDE ready

### Production Environment
- [ ] Web hosting account with PHP/MySQL support
- [ ] Domain name configured
- [ ] SSL certificate installed (recommended)
- [ ] FTP/SFTP access credentials
- [ ] Database credentials from hosting provider

### Files and Permissions
- [ ] Project files downloaded/extracted
- [ ] Web server has read access to all files
- [ ] Write permissions for `uploads/` directory
- [ ] Database connection details available

## 🚀 Installation Methods

### Method 1: Local Development (XAMPP)

#### Step 1: Install XAMPP
1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install XAMPP following the installer instructions
3. Start Apache and MySQL services from XAMPP Control Panel

#### Step 2: Extract Project Files
1. Extract the GPCET website files to `C:\xampp\htdocs\gpcet\`
2. Ensure all files are properly extracted

#### Step 3: Access the Project
1. Open web browser
2. Navigate to `http://localhost/gpcet/`
3. You should see the homepage

### Method 2: Production Server

#### Step 1: Upload Files
1. Connect to your server via FTP/SFTP
2. Upload all project files to your domain's public directory
3. Ensure file permissions are set correctly (755 for directories, 644 for files)

#### Step 2: Set Permissions
```bash
# Set directory permissions
find /path/to/gpcet -type d -exec chmod 755 {} \;

# Set file permissions
find /path/to/gpcet -type f -exec chmod 644 {} \;

# Set uploads directory writable
chmod 777 uploads/
```

## 🗄️ Database Setup

### Method 1: Using phpMyAdmin (Recommended for beginners)

#### Step 1: Create Database
1. Open phpMyAdmin (`http://localhost/phpmyadmin/` for XAMPP)
2. Click "New" to create a new database
3. Enter database name: `engineering_college`
4. Select collation: `utf8mb4_general_ci`
5. Click "Create"

#### Step 2: Import Schema (Optional)
1. Select the created database
2. Click "Import" tab
3. Choose file: `database/schema.sql`
4. Click "Go" to import

### Method 2: Using MySQL Command Line

#### Step 1: Create Database
```sql
mysql -u root -p
CREATE DATABASE engineering_college CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
GRANT ALL PRIVILEGES ON engineering_college.* TO 'your_username'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### Step 2: Import Schema (Optional)
```bash
mysql -u root -p engineering_college < database/schema.sql
```

### Method 3: Automatic Setup (Recommended)
The project includes an automatic database setup feature that will be used in the next steps.

## ⚙️ Configuration

### Step 1: Database Configuration
Edit `config/database.php`:

```php
<?php
class Database {
    private $host = 'localhost';           // Database host
    private $db_name = 'engineering_college'; // Database name
    private $username = 'root';            // Database username
    private $password = '';                // Database password
    // ... rest of the file
}
```

### Step 2: Site Configuration
Update site settings in `config/database.php`:

```php
class Config {
    const SITE_NAME = 'GPCET';
    const SITE_URL = 'http://localhost/gpcet'; // Update for production
    const ADMIN_EMAIL = 'admin@gpcet.edu';
    // ... other settings
}
```

### Step 3: Upload Directory
Ensure the uploads directory exists and is writable:
```bash
mkdir uploads
chmod 777 uploads
```

## 🎯 Initial Setup

### Step 1: Run Quick Setup
1. Open your web browser
2. Navigate to `http://localhost/gpcet/admin/quick-setup.php`
3. The setup script will:
   - Create all necessary database tables
   - Insert sample data
   - Create default admin user
   - Display setup results

### Step 2: Verify Setup Results
You should see a success message with:
- ✅ Database connection successful
- ✅ Essential tables created
- ✅ Sample departments added
- ✅ Sample ticker items added
- ✅ Admin user created

### Step 3: Note Default Credentials
- **Username**: `admin`
- **Password**: `admin123`
- **Email**: `admin@gpcet.edu`

## ✅ Verification

### Step 1: Test Frontend
1. Navigate to `http://localhost/gpcet/`
2. Verify homepage loads correctly
3. Check navigation menu works
4. Test responsive design on mobile

### Step 2: Test Admin Panel
1. Navigate to `http://localhost/gpcet/admin/login.php`
2. Login with default credentials
3. Verify dashboard loads with statistics
4. Test navigation between admin pages

### Step 3: Test Core Features
1. **News Management**: Add/edit news articles
2. **Event Management**: Create events
3. **Department Management**: Add departments
4. **Faculty Management**: Add faculty members
5. **File Upload**: Test image uploads
6. **Contact Form**: Submit test message

## 🔧 Troubleshooting

### Common Issues

#### Database Connection Failed
**Error**: "Connection error: SQLSTATE[HY000] [1045] Access denied"
**Solution**:
1. Check database credentials in `config/database.php`
2. Ensure MySQL service is running
3. Verify database user has proper permissions

#### Permission Denied Errors
**Error**: "Permission denied" when uploading files
**Solution**:
```bash
chmod 777 uploads/
chown -R www-data:www-data uploads/
```

#### PHP Extensions Missing
**Error**: "Call to undefined function"
**Solution**:
1. Check required PHP extensions are installed
2. For XAMPP: Edit `php.ini` and uncomment required extensions
3. Restart Apache service

#### Page Not Found (404)
**Error**: Admin pages return 404 errors
**Solution**:
1. Check file paths are correct
2. Ensure `.htaccess` file exists (if using Apache)
3. Verify web server configuration

#### Session Issues
**Error**: "Session could not be started"
**Solution**:
1. Check PHP session configuration
2. Ensure session directory is writable
3. Verify session cookies are enabled

### Debug Mode
Enable debug mode by adding to `config/database.php`:
```php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

### Log Files
Check these log files for errors:
- Apache: `/var/log/apache2/error.log`
- PHP: `/var/log/php_errors.log`
- MySQL: `/var/log/mysql/error.log`

## 🎉 Post-Installation

### Step 1: Change Default Credentials
1. Login to admin panel
2. Navigate to user management (if available)
3. Change default admin password
4. Update admin email address

### Step 2: Customize Content
1. **Site Information**: Update college name, logo, contact details
2. **Departments**: Add your actual departments
3. **Faculty**: Add real faculty members
4. **News & Events**: Remove sample content, add real content
5. **Banners**: Upload your college banners

### Step 3: Configure Email (Optional)
For contact form notifications, configure SMTP in `config/database.php`:
```php
const SMTP_HOST = 'smtp.gmail.com';
const SMTP_PORT = 587;
const SMTP_USERNAME = 'your-email@gmail.com';
const SMTP_PASSWORD = 'your-app-password';
```

### Step 4: Security Hardening
1. **Remove Setup Files**: Delete `admin/quick-setup.php` after setup
2. **Update Passwords**: Change all default passwords
3. **File Permissions**: Set restrictive permissions on config files
4. **SSL Certificate**: Install SSL for production
5. **Backup Strategy**: Set up regular database backups

### Step 5: Performance Optimization
1. **Enable Caching**: Configure browser caching
2. **Optimize Images**: Compress uploaded images
3. **Minify Assets**: Minify CSS and JavaScript files
4. **Database Optimization**: Add indexes for better performance

## 📚 Next Steps

After successful installation:

1. **Read Documentation**: Review other documentation files
2. **Customize Design**: Modify CSS and templates
3. **Add Content**: Populate with your college data
4. **Test Thoroughly**: Test all features before going live
5. **Set Up Monitoring**: Monitor site performance and errors

## 🆘 Getting Help

If you encounter issues:

1. **Check Troubleshooting Section**: Review common solutions above
2. **Review Error Logs**: Check server and application logs
3. **Verify Requirements**: Ensure all system requirements are met
4. **Test Step by Step**: Follow installation steps carefully
5. **Seek Support**: Contact development team or community

## 📋 Installation Checklist

- [ ] System requirements verified
- [ ] Web server configured and running
- [ ] Database server configured and running
- [ ] Project files extracted to correct location
- [ ] Database configuration updated
- [ ] Quick setup completed successfully
- [ ] Admin login tested
- [ ] Frontend functionality verified
- [ ] File upload permissions set
- [ ] Default credentials changed
- [ ] Sample content customized
- [ ] Security measures implemented
- [ ] Backup strategy configured

---

**Installation Complete!** 🎉

Your GPCET website should now be fully functional. Proceed to customize the content and design according to your college's requirements.