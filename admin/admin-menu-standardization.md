# Admin Menu Standardization - GPCET

## Standardized Admin Menu Order

All admin pages should follow this exact menu structure and order:

### 1. Dashboard
- **File**: `index.php`
- **Icon**: `fas fa-dashboard`
- **Label**: Dashboard

### 2. Departments
- **File**: `manage-departments.php`
- **Icon**: `fas fa-building`
- **Label**: Departments

### 3. Faculty
- **File**: `manage-faculty.php`
- **Icon**: `fas fa-users`
- **Label**: Faculty

### 4. Laboratories
- **File**: `manage-labs.php`
- **Icon**: `fas fa-flask`
- **Label**: Laboratories

### 5. News
- **File**: `news.php`
- **Icon**: `fas fa-newspaper`
- **Label**: News

### 6. Events
- **File**: `events.php`
- **Icon**: `fas fa-calendar`
- **Label**: Events

### 7. Banners
- **File**: `banners.php`
- **Icon**: `fas fa-images`
- **Label**: Banners

### 8. News Ticker
- **File**: `ticker.php`
- **Icon**: `fas fa-bullhorn`
- **Label**: News Ticker

### 9. Messages
- **File**: `messages.php`
- **Icon**: `fas fa-envelope`
- **Label**: Messages
- **Badge**: Show count of new messages

### 10. File Manager
- **File**: `file-manager.php`
- **Icon**: `fas fa-folder`
- **Label**: File Manager

### 11. Logout
- **File**: `logout.php`
- **Icon**: `fas fa-sign-out-alt`
- **Label**: Logout

## Standardized Page Structure

All admin pages should follow this structure:

```php
<?php
$page_title = "Page Title";
$page_heading = "Page Heading";
$additional_css = []; // Optional array of additional CSS files
$additional_js = [];  // Optional array of additional JS files
include 'includes/admin-header.php';

// Page-specific PHP code here
?>

<!-- Page content here -->

<?php include 'includes/admin-footer.php'; ?>
```

## CSS Classes Standardization

### Common Classes:
- `.admin-container` - Main container
- `.admin-sidebar` - Sidebar navigation
- `.admin-main` - Main content area
- `.admin-header` - Page header
- `.admin-content` - Content wrapper
- `.admin-section` - Content sections
- `.admin-table-container` - Table wrapper
- `.admin-table` - Data tables
- `.admin-form` - Forms
- `.admin-actions` - Action button containers

### Alert Classes:
- `.alert.alert-success` - Success messages
- `.alert.alert-error` - Error messages
- `.alert.alert-info` - Info messages

### Button Classes:
- `.btn.btn-primary` - Primary buttons
- `.btn.btn-secondary` - Secondary buttons
- `.btn.btn-success` - Success buttons
- `.btn.btn-warning` - Warning buttons
- `.btn.btn-danger` - Danger buttons
- `.btn.btn-sm` - Small buttons

### Status Badge Classes:
- `.status-badge.status-active` - Active status
- `.status-badge.status-inactive` - Inactive status
- `.status-badge.status-published` - Published status
- `.status-badge.status-draft` - Draft status

## Files Updated:
1. ✅ `admin/includes/admin-nav.php` - Standardized navigation
2. ✅ `admin/includes/admin-header.php` - Standardized header
3. ✅ `admin/includes/admin-footer.php` - Standardized footer
4. ✅ `admin/ticker.php` - Updated to use standardized structure
5. ✅ `admin/manage-faculty.php` - Updated to use standardized structure
6. 🔄 `admin/manage-labs.php` - Needs recreation
7. 🔄 `admin/index.php` - Needs update
8. 🔄 `admin/news.php` - Needs update
9. 🔄 `admin/events.php` - Needs update
10. 🔄 `admin/banners.php` - Needs update
11. 🔄 `admin/messages.php` - Needs update

## Benefits:
- Consistent navigation across all pages
- Standardized CSS classes and styling
- Easier maintenance and updates
- Better user experience
- Consistent active menu highlighting
- Unified message badge system