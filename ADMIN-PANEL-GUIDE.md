# GPCET Website - Admin Panel Guide

## 📋 Table of Contents

1. [Admin Panel Overview](#admin-panel-overview)
2. [Getting Started](#getting-started)
3. [Dashboard](#dashboard)
4. [Content Management](#content-management)
5. [Department Management](#department-management)
6. [User Management](#user-management)
7. [File Management](#file-management)
8. [System Settings](#system-settings)
9. [Security Features](#security-features)
10. [Troubleshooting](#troubleshooting)

## 🎛️ Admin Panel Overview

The GPCET Admin Panel is a comprehensive content management system designed for easy administration of the college website. It provides intuitive interfaces for managing all aspects of the website content.

### Key Features
- **Dashboard** - Overview of site statistics and recent activity
- **Content Management** - News, events, banners, and announcements
- **Department Management** - Departments, faculty, and laboratories
- **Message Management** - Contact form submissions and newsletters
- **File Management** - Upload and organize media files
- **User Management** - Admin user accounts and permissions
- **System Tools** - Database management and diagnostics

### Access Information
- **URL**: `http://your-domain.com/admin/`
- **Default Login**: `admin` / `admin123`
- **Session Timeout**: 1 hour of inactivity

## 🚀 Getting Started

### First Login
1. Navigate to `admin/login.php`
2. Enter default credentials:
   - **Username**: `admin`
   - **Password**: `admin123`
3. Click "Login" to access the dashboard

### Initial Setup Tasks
1. **Change Default Password** - Update admin credentials
2. **Update Site Information** - College name, contact details
3. **Upload Logo** - Replace default logo with college logo
4. **Add Departments** - Create your college departments
5. **Add Faculty** - Input faculty member information
6. **Create Content** - Add news articles and events
7. **Configure Banners** - Set up homepage banners

### Navigation Overview
The admin panel uses a standardized navigation menu:

```
📊 Dashboard          - Site overview and statistics
🏢 Departments        - Department management
👥 Faculty            - Faculty member management  
🧪 Laboratories       - Laboratory management
📰 News               - News article management
📅 Events             - Event management
🖼️ Banners            - Homepage banner management
📢 News Ticker        - Ticker message management
✉️ Messages           - Contact form messages
📁 File Manager       - Media file management
🚪 Logout             - End admin session
```

## 📊 Dashboard

### Overview Statistics
The dashboard displays key metrics:

- **Published News** - Count of active news articles
- **Active Events** - Upcoming and ongoing events
- **Departments** - Number of active departments
- **Newsletter Subscribers** - Subscription count
- **New Messages** - Unread contact messages

### Recent Activity
- **Recent News** - Latest published articles
- **Recent Events** - Newly created events
- **Recent Messages** - Latest contact form submissions
- **System Activity** - Login history and changes

### Quick Actions
- **Add News Article** - Create new news content
- **Add Event** - Schedule new events
- **View Messages** - Check contact form submissions
- **Upload Files** - Add media to file manager

## 📝 Content Management

### News Management

#### Adding News Articles
1. Navigate to **News** section
2. Click **"Add New Article"**
3. Fill in the form:
   - **Title** - Article headline
   - **Content** - Full article text (rich text editor)
   - **Excerpt** - Brief summary (auto-generated if empty)
   - **Category** - Select appropriate category
   - **Author** - Article author name
   - **Image** - Featured image URL
   - **Published Date** - Publication date
   - **Status** - Draft/Published/Archived
   - **Featured** - Highlight on homepage

#### News Categories
- **General** - General college news
- **Academic** - Academic announcements
- **Research** - Research achievements
- **Achievement** - Awards and recognitions
- **Partnership** - Industry partnerships
- **Sustainability** - Environmental initiatives
- **International** - Global collaborations
- **Innovation** - Innovation and technology

#### Managing Existing News
- **Edit** - Modify article content and settings
- **Delete** - Move to archived status
- **Feature/Unfeature** - Toggle homepage highlighting
- **View** - Preview article as visitors see it

### Event Management

#### Creating Events
1. Go to **Events** section
2. Click **"Add New Event"**
3. Complete the event form:
   - **Title** - Event name
   - **Description** - Detailed event information
   - **Category** - Event type
   - **Start/End Date** - Event duration
   - **Start/End Time** - Event timing
   - **Location** - Venue information
   - **Image** - Event poster/image
   - **Registration** - Enable/disable registration
   - **Registration Deadline** - Last date to register
   - **Max Participants** - Capacity limit
   - **Contact Information** - Event coordinator details
   - **Featured** - Highlight on homepage

#### Event Categories
- **Academic** - Academic events
- **Cultural** - Cultural programs
- **Technical** - Technical symposiums
- **Sports** - Sports events
- **Workshop** - Skill development workshops
- **Seminar** - Educational seminars
- **Conference** - Academic conferences
- **Competition** - Competitive events

#### Event Status Management
- **Upcoming** - Future events
- **Ongoing** - Currently happening
- **Completed** - Past events
- **Cancelled** - Cancelled events

### Banner Management

#### Creating Homepage Banners
1. Access **Banners** section
2. Click **"Add New Banner"**
3. Configure banner settings:
   - **Title** - Main banner text
   - **Subtitle** - Secondary text
   - **Description** - Additional information
   - **Image** - Banner background image
   - **Button Text** - Call-to-action text
   - **Button URL** - Link destination
   - **Display Order** - Banner sequence
   - **Active Status** - Show/hide banner

#### Banner Best Practices
- **Image Size** - Recommended 1920x600 pixels
- **File Format** - JPG or PNG
- **File Size** - Under 500KB for fast loading
- **Text Contrast** - Ensure readability over image
- **Mobile Optimization** - Test on mobile devices

#### Reordering Banners
- Use drag-and-drop functionality
- Lower numbers display first
- Inactive banners don't appear on site

### News Ticker Management

#### Adding Ticker Messages
1. Navigate to **News Ticker** section
2. Click **"Add New Ticker Item"**
3. Enter ticker details:
   - **Text** - Message content (max 200 characters)
   - **Priority** - Display importance (1-4)
   - **Active Status** - Enable/disable message

#### Priority Levels
- **1 - Low** - Regular announcements
- **2 - Normal** - Standard messages
- **3 - High** - Important notices
- **4 - Urgent** - Critical announcements

#### Ticker Display
- Messages scroll continuously on homepage
- Higher priority items may display more frequently
- Inactive messages are hidden from display

## 🏢 Department Management

### Adding Departments
1. Go to **Departments** section
2. Click **"Add New Department"**
3. Fill department information:
   - **Code** - Department abbreviation (e.g., CSE, MECH)
   - **Name** - Full department name
   - **Description** - Department overview
   - **Head Name** - Department head
   - **Faculty Count** - Number of faculty
   - **Student Count** - Number of students
   - **Image** - Department photo
   - **Facilities** - Available facilities
   - **Specializations** - Areas of expertise
   - **Achievements** - Notable accomplishments
   - **Programs** - Offered courses (B.Tech, M.Tech, etc.)
   - **Status** - Active/Inactive

### Faculty Management

#### Adding Faculty Members
1. Access **Faculty** section
2. Click **"Add Faculty Member"**
3. Complete faculty profile:
   - **Department** - Select department
   - **Name** - Full name
   - **Designation** - Job title
   - **Qualification** - Educational background
   - **Specialization** - Areas of expertise
   - **Experience** - Years of experience
   - **Email** - Contact email
   - **Phone** - Contact number
   - **Photo** - Profile image
   - **Research Interests** - Research areas
   - **Publications** - Published works
   - **Awards** - Recognitions received
   - **Head of Department** - HOD designation
   - **Display Order** - Listing sequence
   - **Status** - Active/Inactive

#### Faculty Filtering
- **By Department** - View department-specific faculty
- **By Status** - Active/Inactive filter
- **Search** - Find by name, designation, or specialization

### Laboratory Management

#### Adding Laboratories
1. Navigate to **Laboratories** section
2. Click **"Add New Laboratory"**
3. Enter lab details:
   - **Department** - Associated department
   - **Name** - Laboratory name
   - **Description** - Lab overview
   - **Equipment** - Available equipment list
   - **Features** - Key features
   - **Capacity** - Student capacity
   - **Image** - Lab photo
   - **In-charge Faculty** - Responsible faculty member
   - **Display Order** - Listing sequence
   - **Status** - Active/Inactive

#### Equipment Management
- Use rich text editor for detailed equipment lists
- Include specifications and quantities
- Update regularly for accuracy

## 👤 User Management

### Admin User Accounts
- **Super Admin** - Full system access
- **Admin** - Content management access
- **Editor** - Limited content editing

### Managing Admin Users
1. Access user management (if available)
2. Add new admin users
3. Set appropriate permissions
4. Monitor login activity

### Password Security
- Use strong passwords (8+ characters)
- Include uppercase, lowercase, numbers, symbols
- Change passwords regularly
- Don't share login credentials

## 📁 File Management

### File Manager Features
- **Upload Files** - Add images, documents, media
- **Organize Folders** - Create directory structure
- **File Preview** - View images and documents
- **File Information** - Size, type, upload date
- **Delete Files** - Remove unused files

### Uploading Files
1. Go to **File Manager**
2. Click **"Upload Files"**
3. Select files or drag-and-drop
4. Wait for upload completion
5. Files appear in current directory

### Supported File Types
- **Images** - JPG, PNG, GIF, WebP
- **Documents** - PDF, DOC, DOCX
- **Archives** - ZIP, RAR
- **Maximum Size** - 5MB per file

### File Organization
- Create folders for different content types
- Use descriptive file names
- Regularly clean up unused files
- Maintain consistent naming conventions

## ✉️ Message Management

### Contact Form Messages
- **New** - Unread messages (highlighted)
- **Read** - Viewed messages
- **Replied** - Responded messages

### Message Actions
1. **View Details** - Read full message
2. **Mark as Read** - Change status
3. **Add Notes** - Internal comments
4. **Delete** - Remove message
5. **Reply** - Respond to sender (if email configured)

### Newsletter Subscriptions
- View subscriber list
- Export subscriber data
- Manage subscription status
- Send newsletters (if configured)

## ⚙️ System Settings

### Database Management
- **Quick Setup** - Initialize database tables
- **Check Database** - Verify table structure
- **Diagnose Issues** - Troubleshoot problems
- **Test Connections** - Verify database connectivity

### System Diagnostics
1. Navigate to diagnostic tools
2. Run system checks
3. Review error reports
4. Apply recommended fixes

### Backup and Maintenance
- Regular database backups
- File system backups
- Update system regularly
- Monitor error logs

## 🔒 Security Features

### Authentication
- Session-based login system
- Automatic logout after inactivity
- Password hashing (bcrypt)
- Login attempt monitoring

### Data Protection
- SQL injection prevention
- XSS protection
- CSRF token validation
- Input sanitization

### File Upload Security
- File type validation
- Size restrictions
- Malware scanning (recommended)
- Secure file storage

### Best Practices
1. **Regular Updates** - Keep system updated
2. **Strong Passwords** - Use complex passwords
3. **Limited Access** - Minimum required permissions
4. **Regular Backups** - Backup data frequently
5. **Monitor Activity** - Check login logs
6. **Secure Hosting** - Use HTTPS in production

## 🔧 Troubleshooting

### Common Issues

#### Login Problems
**Issue**: Cannot login to admin panel
**Solutions**:
1. Verify username and password
2. Check database connection
3. Clear browser cache and cookies
4. Try different browser
5. Check session configuration

#### File Upload Errors
**Issue**: Cannot upload files
**Solutions**:
1. Check file size (max 5MB)
2. Verify file type is allowed
3. Ensure uploads directory is writable
4. Check PHP upload settings
5. Verify disk space availability

#### Database Errors
**Issue**: Database connection failed
**Solutions**:
1. Check database credentials in config
2. Verify MySQL service is running
3. Test database connection
4. Check database permissions
5. Review error logs

#### Page Not Loading
**Issue**: Admin pages not displaying
**Solutions**:
1. Check file permissions
2. Verify web server configuration
3. Review error logs
4. Check .htaccess file
5. Test with different browser

### Getting Help
1. **Check Error Logs** - Review server error logs
2. **Database Diagnostics** - Run diagnostic tools
3. **System Requirements** - Verify server requirements
4. **Documentation** - Review installation guide
5. **Support** - Contact technical support

### Maintenance Tasks
- **Daily** - Check for new messages
- **Weekly** - Review content and update
- **Monthly** - Backup database and files
- **Quarterly** - Update system and security review

## 📚 Additional Resources

### Training Materials
- **Video Tutorials** - Step-by-step guides
- **User Manual** - Detailed instructions
- **FAQ** - Frequently asked questions
- **Best Practices** - Recommended workflows

### Support Channels
- **Documentation** - Comprehensive guides
- **Community Forum** - User discussions
- **Technical Support** - Direct assistance
- **Training Sessions** - Live demonstrations

---

**Admin Panel Version**: 1.0  
**Last Updated**: February 2026  
**Support**: Available 24/7