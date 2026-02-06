# GPCET Website - API Documentation

## 📋 Table of Contents

1. [API Overview](#api-overview)
2. [Authentication](#authentication)
3. [Response Format](#response-format)
4. [Error Handling](#error-handling)
5. [Endpoints](#endpoints)
6. [Usage Examples](#usage-examples)
7. [Rate Limiting](#rate-limiting)
8. [Security](#security)

## 🌐 API Overview

The GPCET Website provides a RESTful API for managing content and retrieving data. The API is designed to be simple, consistent, and easy to integrate with frontend applications or third-party services.

### Base URL
```
http://localhost/gpcet/api/
```

### API Version
Current Version: `v1.0`

### Content Type
All API requests and responses use JSON format:
```
Content-Type: application/json
```

## 🔐 Authentication

### Admin Authentication
Most write operations require admin authentication through PHP sessions. Users must be logged in through the admin panel.

### Public Endpoints
Read-only endpoints are publicly accessible without authentication.

### Session-Based Authentication
```php
// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Return unauthorized error
}
```

## 📊 Response Format

### Success Response
```json
{
    "success": true,
    "message": "Operation completed successfully",
    "data": {
        // Response data here
    },
    "count": 10,
    "total": 100
}
```

### Error Response
```json
{
    "success": false,
    "message": "Error description",
    "error_code": "ERROR_CODE",
    "details": {
        // Additional error details
    }
}
```

### HTTP Status Codes
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `404` - Not Found
- `500` - Internal Server Error

## ❌ Error Handling

### Common Error Codes
- `INVALID_REQUEST` - Malformed request
- `MISSING_PARAMETERS` - Required parameters missing
- `UNAUTHORIZED` - Authentication required
- `NOT_FOUND` - Resource not found
- `DATABASE_ERROR` - Database operation failed
- `VALIDATION_ERROR` - Data validation failed

### Error Response Example
```json
{
    "success": false,
    "message": "Validation failed",
    "error_code": "VALIDATION_ERROR",
    "details": {
        "field": "title",
        "message": "Title is required"
    }
}
```

## 🛠️ Endpoints

### 1. News API (`api/news.php`)

#### Get All News
```http
GET /api/news.php
```

**Parameters:**
- `limit` (optional) - Number of items to return (default: 10)
- `offset` (optional) - Number of items to skip (default: 0)
- `category` (optional) - Filter by category
- `status` (optional) - Filter by status (published, draft)
- `featured` (optional) - Filter featured news (1 or 0)

**Response:**
```json
{
    "success": true,
    "news": [
        {
            "id": 1,
            "title": "News Title",
            "content": "News content...",
            "excerpt": "Brief excerpt...",
            "category": "general",
            "author": "Admin",
            "image_url": "uploads/news-image.jpg",
            "published_date": "2024-02-04",
            "status": "published",
            "featured": 1,
            "views": 150,
            "created_at": "2024-02-04 10:00:00"
        }
    ],
    "total": 25
}
```

#### Get Single News Item
```http
GET /api/news.php?action=get&id=1
```

#### Create News (Admin Only)
```http
POST /api/news.php
```

**Request Body:**
```json
{
    "action": "create",
    "title": "News Title",
    "content": "Full news content...",
    "excerpt": "Brief excerpt",
    "category": "general",
    "author": "Admin",
    "image_url": "uploads/image.jpg",
    "published_date": "2024-02-04",
    "status": "published",
    "featured": 1
}
```

### 2. Events API (`api/events.php`)

#### Get All Events
```http
GET /api/events.php
```

**Parameters:**
- `limit` (optional) - Number of items to return
- `category` (optional) - Filter by category
- `status` (optional) - Filter by status
- `upcoming` (optional) - Get only upcoming events (1)
- `featured` (optional) - Filter featured events

**Response:**
```json
{
    "success": true,
    "events": [
        {
            "id": 1,
            "title": "Tech Symposium 2024",
            "description": "Annual technical symposium...",
            "category": "technical",
            "start_date": "2024-03-15",
            "end_date": "2024-03-16",
            "start_time": "09:00:00",
            "end_time": "17:00:00",
            "location": "Main Auditorium",
            "image_url": "uploads/event-image.jpg",
            "registration_open": 1,
            "registration_deadline": "2024-03-10",
            "max_participants": 500,
            "contact_email": "events@gpcet.edu",
            "contact_phone": "+91-9876543210",
            "featured": 1,
            "status": "upcoming"
        }
    ]
}
```

### 3. Departments API (`api/departments.php`)

#### Get All Departments
```http
GET /api/departments.php
```

**Response:**
```json
{
    "success": true,
    "departments": [
        {
            "id": 1,
            "code": "CSE",
            "name": "Computer Science & Engineering",
            "description": "Leading department in computer science...",
            "head_name": "Dr. John Smith",
            "faculty_count": 15,
            "student_count": 240,
            "image_url": "uploads/cse-dept.jpg",
            "facilities": "Modern computer labs, research center...",
            "specializations": "AI, ML, Data Science, Cybersecurity",
            "achievements": "Best department award 2023...",
            "programs": "B.Tech, M.Tech, PhD",
            "status": "active"
        }
    ]
}
```

### 4. Faculty API (`api/faculty.php`)

#### Get All Faculty
```http
GET /api/faculty.php
```

**Parameters:**
- `department_id` (optional) - Filter by department
- `status` (optional) - Filter by status (active, inactive)

**Response:**
```json
{
    "success": true,
    "faculty": [
        {
            "id": 1,
            "department_id": 1,
            "name": "Dr. Jane Doe",
            "designation": "Professor",
            "qualification": "PhD in Computer Science",
            "specialization": "Machine Learning, Data Mining",
            "experience_years": 12,
            "email": "jane.doe@gpcet.edu",
            "phone": "+91-9876543210",
            "image_url": "uploads/faculty/jane-doe.jpg",
            "research_interests": "AI, ML, Deep Learning",
            "publications": "50+ research papers",
            "awards": "Best Teacher Award 2023",
            "is_hod": 1,
            "display_order": 1,
            "status": "active"
        }
    ]
}
```

### 5. Laboratories API (`api/laboratories.php`)

#### Get All Laboratories
```http
GET /api/laboratories.php
```

**Parameters:**
- `department_id` (optional) - Filter by department
- `status` (optional) - Filter by status

**Response:**
```json
{
    "success": true,
    "laboratories": [
        {
            "id": 1,
            "department_id": 1,
            "name": "Computer Networks Lab",
            "description": "Advanced networking laboratory...",
            "equipment": "Cisco routers, switches, servers...",
            "features": "High-speed internet, modern equipment",
            "capacity": 30,
            "image_url": "uploads/labs/network-lab.jpg",
            "incharge_faculty_id": 1,
            "display_order": 1,
            "status": "active"
        }
    ]
}
```

### 6. Banners API (`api/banners.php`)

#### Get Active Banners
```http
GET /api/banners.php
```

**Response:**
```json
{
    "success": true,
    "banners": [
        {
            "id": 1,
            "title": "Welcome to GPCET",
            "subtitle": "Excellence in Engineering Education",
            "description": "Join us for a bright future...",
            "image_url": "uploads/banners/welcome-banner.jpg",
            "button_text": "Learn More",
            "button_url": "pages/about.html",
            "display_order": 1,
            "is_active": 1
        }
    ]
}
```

### 7. News Ticker API (`api/ticker.php`)

#### Get Active Ticker Items
```http
GET /api/ticker.php
```

**Response:**
```json
{
    "success": true,
    "ticker_items": [
        {
            "id": 1,
            "text": "🎓 Admissions open for Academic Year 2024-25",
            "priority": 4,
            "active": 1,
            "created_at": "2024-02-04 10:00:00"
        }
    ]
}
```

### 8. Contact API (`api/contact.php`)

#### Submit Contact Message
```http
POST /api/contact.php
```

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+91-9876543210",
    "subject": "Inquiry about admissions",
    "message": "I would like to know about admission process..."
}
```

**Response:**
```json
{
    "success": true,
    "message": "Your message has been sent successfully!"
}
```

### 9. Newsletter API (`api/newsletter.php`)

#### Subscribe to Newsletter
```http
POST /api/newsletter.php
```

**Request Body:**
```json
{
    "email": "subscriber@example.com",
    "name": "John Doe"
}
```

## 💡 Usage Examples

### JavaScript/AJAX Examples

#### Fetch News Articles
```javascript
fetch('/api/news.php?limit=5&category=general')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('News articles:', data.news);
        } else {
            console.error('Error:', data.message);
        }
    })
    .catch(error => console.error('Network error:', error));
```

#### Submit Contact Form
```javascript
const formData = {
    name: 'John Doe',
    email: 'john@example.com',
    subject: 'Inquiry',
    message: 'Hello, I have a question...'
};

fetch('/api/contact.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
    },
    body: JSON.stringify(formData)
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        alert('Message sent successfully!');
    } else {
        alert('Error: ' + data.message);
    }
});
```

#### Load Department Faculty
```javascript
function loadDepartmentFaculty(departmentId) {
    fetch(`/api/faculty.php?department_id=${departmentId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayFaculty(data.faculty);
            }
        });
}
```

### PHP Examples

#### Get News for Homepage
```php
<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/gpcet/api/news.php?limit=3&featured=1');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
if ($data['success']) {
    foreach ($data['news'] as $article) {
        echo "<h3>" . $article['title'] . "</h3>";
        echo "<p>" . $article['excerpt'] . "</p>";
    }
}
?>
```

## 🚦 Rate Limiting

### Current Limits
- **Public Endpoints**: 100 requests per hour per IP
- **Admin Endpoints**: 1000 requests per hour per session

### Rate Limit Headers
```http
X-RateLimit-Limit: 100
X-RateLimit-Remaining: 95
X-RateLimit-Reset: 1640995200
```

### Rate Limit Exceeded Response
```json
{
    "success": false,
    "message": "Rate limit exceeded",
    "error_code": "RATE_LIMIT_EXCEEDED",
    "retry_after": 3600
}
```

## 🔒 Security

### Input Validation
- All input is sanitized and validated
- SQL injection prevention using prepared statements
- XSS protection with output encoding
- File upload validation and restrictions

### CORS Policy
```php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
```

### Security Headers
```php
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
```

### Best Practices
1. **Always validate input** on both client and server side
2. **Use HTTPS** in production environments
3. **Implement proper authentication** for admin endpoints
4. **Log API usage** for monitoring and debugging
5. **Keep API keys secure** if implementing API key authentication

## 🧪 Testing

### Test Endpoints
Use tools like Postman, curl, or browser developer tools to test API endpoints.

#### Test with curl
```bash
# Get news articles
curl -X GET "http://localhost/gpcet/api/news.php?limit=5"

# Submit contact form
curl -X POST "http://localhost/gpcet/api/contact.php" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@example.com","subject":"Test","message":"Test message"}'
```

### Response Validation
Always check the `success` field in responses:
```javascript
if (data.success) {
    // Handle successful response
    console.log(data.data);
} else {
    // Handle error
    console.error(data.message);
}
```

## 📚 Additional Resources

- **Frontend Integration**: See `js/main.js` for implementation examples
- **Admin Panel**: Admin endpoints require session authentication
- **Database Schema**: See `DATABASE-SCHEMA.md` for table structures
- **Security Guide**: See `SECURITY-GUIDE.md` for security best practices

---

**API Version**: 1.0  
**Last Updated**: February 2026  
**Status**: Active