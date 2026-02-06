# TechEng College - Dynamic Backend System

A complete PHP and MySQL backend system for the engineering college website with admin panel and REST APIs.

## 🚀 Features

### Frontend Features
- **Dynamic Content Loading**: All content loaded from MySQL database via REST APIs
- **Real-time Search & Filtering**: Advanced search and category filtering
- **Event Registration**: Students can register for events with form validation
- **Newsletter Subscription**: Email subscription with verification system
- **Contact Form**: Dynamic contact form with database storage
- **Responsive Design**: Mobile-first responsive design

### Backend Features
- **REST APIs**: Complete RESTful API system for all operations
- **Admin Panel**: Full-featured admin dashboard for content management
- **User Authentication**: Secure admin login system
- **Database Management**: Comprehensive MySQL database with proper relationships
- **Content Management**: CRUD operations for news, events, departments
- **Analytics**: View counts, registration tracking, subscriber management

## 📁 Project Structure

```
├── api/                    # REST API endpoints
│   ├── departments.php     # Departments API
│   ├── news.php           # News API
│   ├── events.php         # Events API
│   ├── newsletter.php     # Newsletter API
│   └── contact.php        # Contact API
├── admin/                 # Admin panel
│   ├── index.php          # Dashboard
│   ├── login.php          # Admin login
│   ├── admin-styles.css   # Admin styling
│   ├── admin-script.js    # Admin JavaScript
│   └── logout.php         # Logout handler
├── config/                # Configuration files
│   └── database.php       # Database config & utilities
├── database/              # Database schema
│   └── schema.sql         # Complete database structure
├── js/                    # Frontend JavaScript
│   ├── main.js           # Main site functionality
│   └── news-events.js    # News & events page
├── styles/                # CSS files
│   └── main.css          # Main stylesheet
├── pages/                 # HTML pages
│   ├── about.html        # About page
│   └── news-events.html  # News & events page
└── index.html            # Homepage
```

## 🛠 Installation & Setup

### 1. Database Setup

1. **Create Database**:
   ```sql
   CREATE DATABASE engineering_college;
   ```

2. **Import Schema**:
   ```bash
   mysql -u root -p engineering_college < database/schema.sql
   ```

3. **Configure Database Connection**:
   Edit `config/database.php`:
   ```php
   private $host = 'localhost';
   private $db_name = 'engineering_college';
   private $username = 'root';
   private $password = 'your_password';
   ```

### 2. Web Server Setup

1. **Apache/Nginx**: Place files in web server document root
2. **PHP Requirements**: PHP 7.4+ with PDO MySQL extension
3. **Permissions**: Ensure write permissions for upload directories

### 3. Admin Access

- **URL**: `http://yoursite.com/admin/`
- **Default Login**: 
  - Username: `admin`
  - Password: `admin123`

## 📊 Database Schema

### Core Tables

1. **departments**: Engineering departments information
2. **news**: News articles with categories and publishing status
3. **events**: Events with registration management
4. **event_registrations**: Student event registrations
5. **newsletter_subscriptions**: Email subscribers
6. **contact_messages**: Contact form submissions
7. **admin_users**: Admin user accounts

### Key Features

- **Foreign Key Relationships**: Proper data integrity
- **Status Management**: Draft/published states
- **Audit Trail**: Created/updated timestamps
- **Soft Deletes**: Status-based deletion for data preservation

## 🔌 API Endpoints

### Departments API (`/api/departments.php`)
- `GET`: Retrieve all active departments
- `POST`: Create new department (admin)
- `PUT`: Update department (admin)
- `DELETE`: Deactivate department (admin)

### News API (`/api/news.php`)
- `GET`: Retrieve news with pagination and filtering
- `GET /?id=1`: Get specific news article
- `POST`: Create news article (admin)
- `PUT`: Update news article (admin)
- `DELETE`: Archive news article (admin)

**Query Parameters**:
- `page`: Page number for pagination
- `limit`: Items per page
- `category`: Filter by category
- `search`: Search in title/content
- `featured`: Show only featured items

### Events API (`/api/events.php`)
- `GET`: Retrieve events with filtering
- `GET /?id=1`: Get specific event
- `POST`: Create event (admin)
- `POST /?action=register`: Register for event
- `PUT`: Update event (admin)
- `DELETE`: Cancel event (admin)

### Newsletter API (`/api/newsletter.php`)
- `GET`: Get subscribers (admin)
- `POST`: Subscribe to newsletter
- `DELETE`: Unsubscribe

### Contact API (`/api/contact.php`)
- `GET`: Get messages (admin)
- `POST`: Submit contact message
- `PUT`: Update message status (admin)
- `DELETE`: Delete message (admin)

## 🎛 Admin Panel Features

### Dashboard
- **Statistics Overview**: Count of news, events, departments, subscribers
- **Recent Activity**: Latest news, upcoming events, new messages
- **Quick Actions**: Direct links to management sections

### Content Management
- **News Management**: Create, edit, publish/unpublish news articles
- **Event Management**: Create events, manage registrations
- **Department Management**: Update department information
- **Message Management**: View and respond to contact messages
- **Subscriber Management**: View newsletter subscribers

### Security Features
- **Session Management**: Secure admin sessions
- **Password Hashing**: Bcrypt password hashing
- **Input Sanitization**: XSS and SQL injection prevention
- **Role-based Access**: Different admin roles (super_admin, admin, editor)

## 🔧 Configuration Options

### Site Settings (`config/database.php`)
```php
const SITE_NAME = 'TechEng College';
const SITE_URL = 'http://localhost/engineering-college';
const NEWS_PER_PAGE = 6;
const EVENTS_PER_PAGE = 12;
```

### File Upload Settings
```php
const MAX_FILE_SIZE = 5242880; // 5MB
const ALLOWED_IMAGE_TYPES = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
const UPLOAD_PATH = 'uploads/';
```

## 🚀 Frontend Integration

### JavaScript API Calls
```javascript
// Fetch departments
const response = await fetch('api/departments.php');
const result = await response.json();

// Submit contact form
const result = await fetch('api/contact.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(formData)
});
```

### Dynamic Content Loading
- **Departments**: Loaded from database with stats
- **News**: Paginated news with search and filtering
- **Events**: Event listing with registration functionality
- **Contact Forms**: Real-time form submission with validation

## 🔒 Security Considerations

1. **Input Validation**: All inputs sanitized and validated
2. **SQL Injection Prevention**: Prepared statements used throughout
3. **XSS Protection**: HTML entities escaped in output
4. **CSRF Protection**: Consider implementing CSRF tokens for forms
5. **File Upload Security**: Restricted file types and sizes
6. **Session Security**: Secure session configuration

## 📈 Performance Optimizations

1. **Database Indexing**: Proper indexes on frequently queried columns
2. **Pagination**: Limit query results with pagination
3. **Caching**: Consider implementing Redis/Memcached for production
4. **Image Optimization**: Compress and resize uploaded images
5. **CDN Integration**: Use CDN for static assets in production

## 🧪 Testing

### API Testing
Use tools like Postman or curl to test API endpoints:

```bash
# Get news
curl -X GET "http://localhost/api/news.php?limit=5"

# Submit contact form
curl -X POST "http://localhost/api/contact.php" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@example.com","message":"Test message"}'
```

### Database Testing
- Verify foreign key constraints
- Test data integrity with various operations
- Check performance with large datasets

## 🚀 Deployment

### Production Checklist
1. **Environment Configuration**: Update database credentials
2. **Security Headers**: Add security headers in web server config
3. **HTTPS**: Enable SSL/TLS encryption
4. **Error Logging**: Configure proper error logging
5. **Backup Strategy**: Implement database backup system
6. **Monitoring**: Set up application monitoring

### Recommended Production Setup
- **Web Server**: Apache/Nginx with PHP-FPM
- **Database**: MySQL 8.0+ or MariaDB 10.4+
- **PHP**: PHP 8.0+ with OPcache enabled
- **SSL**: Let's Encrypt or commercial SSL certificate
- **Monitoring**: New Relic, DataDog, or similar

## 📞 Support

For technical support or questions:
- Check the API documentation in each endpoint file
- Review the database schema in `database/schema.sql`
- Examine the admin panel code for management examples
- Test API endpoints using the provided examples

## 🔄 Future Enhancements

1. **File Upload System**: Image upload for news and events
2. **Email System**: SMTP integration for notifications
3. **Advanced Analytics**: Detailed reporting and analytics
4. **Multi-language Support**: Internationalization
5. **API Rate Limiting**: Implement rate limiting for APIs
6. **Advanced Search**: Full-text search with Elasticsearch
7. **Mobile App API**: Extended API for mobile applications