# GPCET Website - Database Schema Documentation

## 📋 Table of Contents

1. [Database Overview](#database-overview)
2. [Schema Design](#schema-design)
3. [Tables](#tables)
4. [Relationships](#relationships)
5. [Indexes](#indexes)
6. [Sample Data](#sample-data)
7. [Migration Scripts](#migration-scripts)
8. [Backup Strategy](#backup-strategy)

## 🗄️ Database Overview

### Database Information
- **Name**: `engineering_college`
- **Engine**: InnoDB
- **Character Set**: utf8mb4
- **Collation**: utf8mb4_general_ci
- **Version**: MySQL 5.7+ / MariaDB 10.2+

### Design Principles
- **Normalization**: 3NF (Third Normal Form)
- **Referential Integrity**: Foreign key constraints
- **Data Types**: Appropriate types for optimal storage
- **Indexing**: Strategic indexes for performance
- **Timestamps**: Created/updated timestamps for audit trail

## 🏗️ Schema Design

### Entity Relationship Diagram
```
┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│ departments │────│   faculty   │────│laboratories │
└─────────────┘    └─────────────┘    └─────────────┘
                           │
                           │
                   ┌─────────────┐
                   │    news     │
                   └─────────────┘
                           │
                   ┌─────────────┐
                   │   events    │
                   └─────────────┘
```

## 📊 Tables

### 1. departments
Stores information about college departments.

```sql
CREATE TABLE departments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(10) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    head_name VARCHAR(255),
    faculty_count INT DEFAULT 0,
    student_count INT DEFAULT 0,
    image_url VARCHAR(500),
    facilities TEXT,
    specializations TEXT,
    achievements TEXT,
    programs TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active'
);
```

**Columns:**
- `id` - Primary key, auto-increment
- `code` - Department code (e.g., 'CSE', 'MECH')
- `name` - Full department name
- `description` - Department description
- `head_name` - Head of department name
- `faculty_count` - Number of faculty members
- `student_count` - Number of students
- `image_url` - Department image path
- `facilities` - Available facilities
- `specializations` - Areas of specialization
- `achievements` - Department achievements
- `programs` - Offered programs (B.Tech, M.Tech, etc.)
- `status` - Active/Inactive status

### 2. faculty
Stores faculty member information.

```sql
CREATE TABLE faculty (
    id INT PRIMARY KEY AUTO_INCREMENT,
    department_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    designation VARCHAR(100) NOT NULL,
    qualification VARCHAR(255),
    specialization TEXT,
    experience_years INT DEFAULT 0,
    email VARCHAR(255),
    phone VARCHAR(20),
    image_url VARCHAR(500),
    research_interests TEXT,
    publications TEXT,
    awards TEXT,
    is_hod BOOLEAN DEFAULT FALSE,
    display_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE
);
```

**Columns:**
- `id` - Primary key, auto-increment
- `department_id` - Foreign key to departments table
- `name` - Faculty member full name
- `designation` - Job title (Professor, Associate Professor, etc.)
- `qualification` - Educational qualifications
- `specialization` - Areas of expertise
- `experience_years` - Years of experience
- `email` - Email address
- `phone` - Phone number
- `image_url` - Profile photo path
- `research_interests` - Research areas
- `publications` - Published works
- `awards` - Awards and recognitions
- `is_hod` - Head of Department flag
- `display_order` - Display order on pages
- `status` - Active/Inactive status

### 3. laboratories
Stores laboratory information.

```sql
CREATE TABLE laboratories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    department_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    equipment TEXT,
    features TEXT,
    capacity INT DEFAULT 0,
    image_url VARCHAR(500),
    incharge_faculty_id INT,
    display_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
    FOREIGN KEY (incharge_faculty_id) REFERENCES faculty(id) ON DELETE SET NULL
);
```

**Columns:**
- `id` - Primary key, auto-increment
- `department_id` - Foreign key to departments table
- `name` - Laboratory name
- `description` - Laboratory description
- `equipment` - Available equipment list
- `features` - Key features
- `capacity` - Student capacity
- `image_url` - Laboratory image path
- `incharge_faculty_id` - Foreign key to faculty table
- `display_order` - Display order
- `status` - Active/Inactive status

### 4. news
Stores news articles.

```sql
CREATE TABLE news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    excerpt VARCHAR(500),
    category ENUM('general', 'academic', 'research', 'achievement', 'partnership', 'sustainability', 'international', 'innovation') DEFAULT 'general',
    author VARCHAR(255),
    image_url VARCHAR(500),
    published_date DATE,
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    featured BOOLEAN DEFAULT FALSE,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Columns:**
- `id` - Primary key, auto-increment
- `title` - News article title
- `content` - Full article content
- `excerpt` - Brief summary
- `category` - News category
- `author` - Article author
- `image_url` - Featured image path
- `published_date` - Publication date
- `status` - Draft/Published/Archived
- `featured` - Featured article flag
- `views` - View count
- `created_at` - Creation timestamp
- `updated_at` - Last update timestamp

### 5. events
Stores event information.

```sql
CREATE TABLE events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category ENUM('academic', 'cultural', 'technical', 'sports', 'workshop', 'seminar', 'conference', 'competition') DEFAULT 'academic',
    start_date DATE NOT NULL,
    end_date DATE,
    start_time TIME,
    end_time TIME,
    location VARCHAR(255),
    image_url VARCHAR(500),
    registration_open BOOLEAN DEFAULT FALSE,
    registration_deadline DATE,
    max_participants INT,
    contact_email VARCHAR(255),
    contact_phone VARCHAR(20),
    featured BOOLEAN DEFAULT FALSE,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 6. banners
Stores homepage banner information.

```sql
CREATE TABLE banners (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(255),
    description TEXT,
    image_url VARCHAR(500) NOT NULL,
    button_text VARCHAR(100),
    button_url VARCHAR(500),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 7. ticker_items
Stores news ticker messages.

```sql
CREATE TABLE ticker_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    text VARCHAR(200) NOT NULL,
    priority INT DEFAULT 2,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 8. contact_messages
Stores contact form submissions.

```sql
CREATE TABLE contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    admin_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 9. newsletter_subscriptions
Stores newsletter subscriptions.

```sql
CREATE TABLE newsletter_subscriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    name VARCHAR(255),
    status ENUM('active', 'inactive', 'unsubscribed') DEFAULT 'active',
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    unsubscribed_at TIMESTAMP NULL
);
```

### 10. admin_users
Stores admin user accounts.

```sql
CREATE TABLE admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(255),
    role ENUM('super_admin', 'admin', 'editor') DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active'
);
```

### 11. event_registrations (Optional)
Stores event registration data.

```sql
CREATE TABLE event_registrations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    event_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    college VARCHAR(255),
    year_of_study VARCHAR(50),
    status ENUM('registered', 'confirmed', 'cancelled') DEFAULT 'registered',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);
```

## 🔗 Relationships

### Primary Relationships

1. **departments → faculty** (One-to-Many)
   - One department can have multiple faculty members
   - Foreign key: `faculty.department_id`

2. **departments → laboratories** (One-to-Many)
   - One department can have multiple laboratories
   - Foreign key: `laboratories.department_id`

3. **faculty → laboratories** (One-to-Many)
   - One faculty member can be in-charge of multiple labs
   - Foreign key: `laboratories.incharge_faculty_id`

4. **events → event_registrations** (One-to-Many)
   - One event can have multiple registrations
   - Foreign key: `event_registrations.event_id`

### Referential Integrity
- **CASCADE DELETE**: When a department is deleted, all related faculty and laboratories are deleted
- **SET NULL**: When a faculty member is deleted, laboratory in-charge is set to NULL
- **RESTRICT**: Prevent deletion if referenced records exist

## 📈 Indexes

### Primary Indexes
All tables have primary key indexes on `id` column.

### Secondary Indexes
```sql
-- Performance indexes
CREATE INDEX idx_faculty_department ON faculty(department_id);
CREATE INDEX idx_faculty_status ON faculty(status);
CREATE INDEX idx_labs_department ON laboratories(department_id);
CREATE INDEX idx_news_status ON news(status);
CREATE INDEX idx_news_category ON news(category);
CREATE INDEX idx_news_published ON news(published_date);
CREATE INDEX idx_events_date ON events(start_date);
CREATE INDEX idx_events_status ON events(status);
CREATE INDEX idx_contact_status ON contact_messages(status);
CREATE INDEX idx_banners_active ON banners(is_active, display_order);
CREATE INDEX idx_ticker_active ON ticker_items(active, priority);

-- Unique indexes
CREATE UNIQUE INDEX idx_departments_code ON departments(code);
CREATE UNIQUE INDEX idx_newsletter_email ON newsletter_subscriptions(email);
CREATE UNIQUE INDEX idx_admin_username ON admin_users(username);
CREATE UNIQUE INDEX idx_admin_email ON admin_users(email);
```

## 📝 Sample Data

### Sample Departments
```sql
INSERT INTO departments (code, name, description, status) VALUES
('CSE', 'Computer Science & Engineering', 'Leading the digital revolution with cutting-edge curriculum in AI, ML, and software development.', 'active'),
('MECH', 'Mechanical Engineering', 'Designing and manufacturing the machines that power our world.', 'active'),
('EEE', 'Electrical & Electronics Engineering', 'Powering the future with innovations in electronics and electrical systems.', 'active'),
('CIVIL', 'Civil Engineering', 'Building sustainable infrastructure for tomorrow\'s cities.', 'active'),
('ECE', 'Electronics & Communication Engineering', 'Connecting the world through advanced communication technologies.', 'active'),
('CHEM', 'Chemical Engineering', 'Transforming raw materials into valuable products through innovative processes.', 'active');
```

### Sample Faculty
```sql
INSERT INTO faculty (department_id, name, designation, qualification, specialization, experience_years, email, status) VALUES
(1, 'Dr. Rajesh Kumar', 'Professor & HOD', 'PhD in Computer Science', 'Machine Learning, Data Science', 15, 'rajesh.kumar@gpcet.edu', 'active'),
(1, 'Dr. Priya Sharma', 'Associate Professor', 'PhD in Software Engineering', 'Software Development, Web Technologies', 10, 'priya.sharma@gpcet.edu', 'active'),
(2, 'Dr. Amit Singh', 'Professor & HOD', 'PhD in Mechanical Engineering', 'Thermal Engineering, Manufacturing', 18, 'amit.singh@gpcet.edu', 'active');
```

### Sample News
```sql
INSERT INTO news (title, content, excerpt, category, author, published_date, status, featured) VALUES
('GPCET Wins National Innovation Award', 'GPCET has been awarded the National Innovation Award for outstanding contributions to engineering education...', 'GPCET receives prestigious national recognition for innovation in engineering education.', 'achievement', 'Admin', '2024-02-01', 'published', 1),
('New Research Lab Inaugurated', 'A state-of-the-art research laboratory was inaugurated in the Computer Science department...', 'Modern research facility opens to enhance student learning experience.', 'academic', 'Admin', '2024-02-03', 'published', 0);
```

## 🔄 Migration Scripts

### Initial Setup Script
The `admin/quick-setup.php` file contains the complete database setup:

```php
// Create all tables
$tables = [
    'departments' => $departmentTable,
    'faculty' => $facultyTable,
    'laboratories' => $labTable,
    'news' => $newsTable,
    'events' => $eventsTable,
    'banners' => $bannersTable,
    'ticker_items' => $tickerTable,
    'contact_messages' => $contactTable,
    'newsletter_subscriptions' => $newsletterTable,
    'admin_users' => $adminTable
];

foreach ($tables as $name => $sql) {
    $conn->exec($sql);
    echo "✓ {$name} table created\n";
}
```

### Version Updates
For future schema updates, create migration files:

```php
// migration_v1_1.php
// Add new column to faculty table
ALTER TABLE faculty ADD COLUMN linkedin_url VARCHAR(255) AFTER email;

// migration_v1_2.php  
// Add new table for student projects
CREATE TABLE student_projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    department_id INT,
    student_names TEXT,
    guide_faculty_id INT,
    year INT,
    status ENUM('ongoing', 'completed') DEFAULT 'ongoing',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id),
    FOREIGN KEY (guide_faculty_id) REFERENCES faculty(id)
);
```

## 💾 Backup Strategy

### Automated Backups
```bash
#!/bin/bash
# Daily backup script
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u root -p engineering_college > backup_${DATE}.sql
```

### Backup Schedule
- **Daily**: Full database backup
- **Weekly**: Compressed backup with rotation
- **Monthly**: Archive backup for long-term storage

### Restore Process
```bash
# Restore from backup
mysql -u root -p engineering_college < backup_20240204_120000.sql
```

## 🔍 Query Examples

### Common Queries

#### Get Department with Faculty Count
```sql
SELECT d.*, COUNT(f.id) as actual_faculty_count 
FROM departments d 
LEFT JOIN faculty f ON d.id = f.department_id AND f.status = 'active'
WHERE d.status = 'active'
GROUP BY d.id;
```

#### Get Recent News with Categories
```sql
SELECT id, title, excerpt, category, published_date, views
FROM news 
WHERE status = 'published' 
ORDER BY published_date DESC 
LIMIT 10;
```

#### Get Upcoming Events
```sql
SELECT * FROM events 
WHERE status = 'upcoming' 
AND start_date >= CURDATE() 
ORDER BY start_date ASC;
```

#### Get Faculty by Department
```sql
SELECT f.*, d.name as department_name 
FROM faculty f 
JOIN departments d ON f.department_id = d.id 
WHERE f.status = 'active' 
ORDER BY d.code, f.is_hod DESC, f.display_order;
```

## 🛠️ Maintenance

### Regular Maintenance Tasks
1. **Optimize Tables**: Run `OPTIMIZE TABLE` monthly
2. **Update Statistics**: Run `ANALYZE TABLE` weekly  
3. **Check Integrity**: Run `CHECK TABLE` monthly
4. **Clean Logs**: Archive old data quarterly

### Performance Monitoring
```sql
-- Check table sizes
SELECT 
    table_name,
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size (MB)'
FROM information_schema.tables 
WHERE table_schema = 'engineering_college'
ORDER BY (data_length + index_length) DESC;

-- Check slow queries
SHOW PROCESSLIST;
```

---

**Database Version**: 1.0  
**Last Updated**: February 2026  
**Schema Status**: Production Ready