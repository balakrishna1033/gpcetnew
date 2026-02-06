# GPCET Website - Development Guide

## 📋 Table of Contents

1. [Development Environment](#development-environment)
2. [Project Structure](#project-structure)
3. [Coding Standards](#coding-standards)
4. [Development Workflow](#development-workflow)
5. [Database Development](#database-development)
6. [Frontend Development](#frontend-development)
7. [Backend Development](#backend-development)
8. [API Development](#api-development)
9. [Testing Guidelines](#testing-guidelines)
10. [Deployment Process](#deployment-process)

## 🛠️ Development Environment

### Required Software
- **PHP 7.4+** - Server-side scripting
- **MySQL 5.7+** - Database management
- **Apache/Nginx** - Web server
- **Git** - Version control
- **Code Editor** - VS Code, PHPStorm, or similar
- **Browser DevTools** - Chrome/Firefox developer tools

### Local Development Setup

#### XAMPP Installation (Windows)
```bash
# Download XAMPP from https://www.apachefriends.org/
# Install XAMPP to C:\xampp\
# Start Apache and MySQL services
# Extract project to C:\xampp\htdocs\gpcet\
```

#### LAMP Stack (Linux)
```bash
# Install Apache, MySQL, PHP
sudo apt update
sudo apt install apache2 mysql-server php php-mysql php-gd php-json php-mbstring

# Clone project
git clone <repository-url> /var/www/html/gpcet
cd /var/www/html/gpcet

# Set permissions
sudo chown -R www-data:www-data .
sudo chmod -R 755 .
sudo chmod -R 777 uploads/
```

#### MAMP (macOS)
```bash
# Download MAMP from https://www.mamp.info/
# Install and start services
# Extract project to /Applications/MAMP/htdocs/gpcet/
```

### Development Tools

#### Code Editor Configuration
**VS Code Extensions:**
- PHP Intelephense
- HTML CSS Support
- JavaScript (ES6) code snippets
- Prettier - Code formatter
- GitLens
- Live Server

**PHPStorm Configuration:**
- Enable PHP 7.4+ support
- Configure database connection
- Set up code style (PSR-12)
- Enable Git integration

#### Browser Extensions
- **Web Developer** - Development tools
- **JSON Viewer** - API response formatting
- **Lighthouse** - Performance auditing
- **React Developer Tools** - If using React (future)

## 📁 Project Structure

### Directory Organization
```
gpcet-website/
├── admin/                     # Admin panel
│   ├── includes/             # Shared admin components
│   │   ├── admin-header.php
│   │   ├── admin-nav.php
│   │   └── admin-footer.php
│   ├── index.php             # Admin dashboard
│   ├── login.php             # Admin login
│   ├── news.php              # News management
│   ├── events.php            # Event management
│   ├── manage-faculty.php    # Faculty management
│   ├── manage-labs.php       # Laboratory management
│   ├── ticker.php            # News ticker management
│   ├── banners.php           # Banner management
│   ├── messages.php          # Message management
│   ├── file-manager.php      # File management
│   ├── admin-styles.css      # Admin panel styles
│   ├── admin-script.js       # Admin panel scripts
│   └── quick-setup.php       # Database setup
├── api/                      # REST API endpoints
│   ├── news.php              # News API
│   ├── events.php            # Events API
│   ├── departments.php       # Departments API
│   ├── faculty.php           # Faculty API
│   ├── laboratories.php      # Laboratories API
│   ├── banners.php           # Banners API
│   ├── ticker.php            # Ticker API
│   ├── contact.php           # Contact API
│   └── newsletter.php        # Newsletter API
├── config/                   # Configuration files
│   └── database.php          # Database configuration
├── database/                 # Database files
│   └── schema.sql            # Database schema
├── pages/                    # Frontend pages
│   ├── about.html            # About page
│   ├── news-events.html      # News & Events page
│   ├── department.php        # Dynamic department page
│   └── departments/          # Individual department pages
├── styles/                   # CSS files
│   └── main.css              # Main stylesheet
├── js/                       # JavaScript files
│   ├── main.js               # Main functionality
│   └── news-events.js        # News & Events functionality
├── uploads/                  # Media uploads
├── data/                     # Static data files
├── docs/                     # Documentation
└── index.html                # Homepage
```

### File Naming Conventions
- **PHP Files**: `kebab-case.php` (e.g., `manage-faculty.php`)
- **CSS Files**: `kebab-case.css` (e.g., `admin-styles.css`)
- **JavaScript Files**: `kebab-case.js` (e.g., `news-events.js`)
- **HTML Files**: `kebab-case.html` (e.g., `news-events.html`)
- **Image Files**: `kebab-case.jpg/png` (e.g., `gpcet-logo.png`)

## 📝 Coding Standards

### PHP Coding Standards (PSR-12)

#### Basic Formatting
```php
<?php
// File header
declare(strict_types=1);

namespace App\Controllers;

use App\Models\News;
use App\Utils\Validator;

/**
 * News Controller
 * Handles news-related operations
 */
class NewsController
{
    private $newsModel;
    
    public function __construct()
    {
        $this->newsModel = new News();
    }
    
    /**
     * Get all news articles
     * 
     * @param array $filters
     * @return array
     */
    public function getAllNews(array $filters = []): array
    {
        $limit = $filters['limit'] ?? 10;
        $offset = $filters['offset'] ?? 0;
        
        return $this->newsModel->getAll($limit, $offset);
    }
}
```

#### Database Queries
```php
// Good - Using prepared statements
public function getNewsByCategory(string $category): array
{
    $query = "SELECT * FROM news WHERE category = ? AND status = 'published' ORDER BY published_date DESC";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([$category]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Bad - Direct query concatenation
public function getNewsByCategory($category)
{
    $query = "SELECT * FROM news WHERE category = '$category'"; // SQL injection risk
    return $this->conn->query($query)->fetchAll();
}
```

#### Error Handling
```php
try {
    $result = $this->performDatabaseOperation();
    return Response::success('Operation completed', $result);
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    return Response::error('Database operation failed');
} catch (Exception $e) {
    error_log("General error: " . $e->getMessage());
    return Response::error('An unexpected error occurred');
}
```

### HTML Standards

#### Semantic HTML5
```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Title - GPCET</title>
    <meta name="description" content="Page description">
</head>
<body>
    <header role="banner">
        <nav role="navigation" aria-label="Main navigation">
            <!-- Navigation content -->
        </nav>
    </header>
    
    <main role="main">
        <section aria-labelledby="section-heading">
            <h2 id="section-heading">Section Title</h2>
            <!-- Section content -->
        </section>
    </main>
    
    <footer role="contentinfo">
        <!-- Footer content -->
    </footer>
</body>
</html>
```

#### Accessibility Guidelines
```html
<!-- Good - Accessible form -->
<form>
    <label for="email">Email Address</label>
    <input type="email" id="email" name="email" required aria-describedby="email-help">
    <div id="email-help">We'll never share your email</div>
    
    <button type="submit" aria-describedby="submit-help">
        Submit Form
    </button>
    <div id="submit-help">Click to submit the form</div>
</form>

<!-- Good - Accessible images -->
<img src="college-building.jpg" alt="GPCET main building with students walking">

<!-- Good - Skip navigation -->
<a href="#main-content" class="skip-link">Skip to main content</a>
```

### CSS Standards (BEM Methodology)

#### BEM Naming Convention
```css
/* Block */
.card {
    display: block;
    background: white;
    border-radius: 8px;
}

/* Element */
.card__title {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.card__content {
    padding: 1rem;
}

.card__image {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

/* Modifier */
.card--featured {
    border: 2px solid #3498db;
}

.card--large {
    max-width: 600px;
}

.card__title--center {
    text-align: center;
}
```

#### CSS Organization
```css
/* 1. CSS Custom Properties */
:root {
    --primary-color: #2c3e50;
    --secondary-color: #3498db;
    --font-size-base: 16px;
}

/* 2. Base Styles */
* {
    box-sizing: border-box;
}

body {
    font-family: var(--font-primary);
    font-size: var(--font-size-base);
    line-height: 1.6;
}

/* 3. Layout Components */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

/* 4. UI Components */
.btn {
    /* Button styles */
}

/* 5. Page-specific Styles */
.homepage-banner {
    /* Homepage specific styles */
}

/* 6. Media Queries */
@media (max-width: 768px) {
    /* Mobile styles */
}
```

### JavaScript Standards (ES6+)

#### Modern JavaScript Patterns
```javascript
// Use const/let instead of var
const API_BASE_URL = '/api';
let currentPage = 1;

// Arrow functions for callbacks
const fetchNews = async (limit = 10) => {
    try {
        const response = await fetch(`${API_BASE_URL}/news.php?limit=${limit}`);
        const data = await response.json();
        return data;
    } catch (error) {
        console.error('Error fetching news:', error);
        throw error;
    }
};

// Class-based components
class NewsManager {
    constructor(container) {
        this.container = container;
        this.news = [];
        this.init();
    }
    
    async init() {
        await this.loadNews();
        this.render();
        this.setupEventListeners();
    }
    
    async loadNews() {
        try {
            const data = await fetchNews();
            this.news = data.news || [];
        } catch (error) {
            this.showError('Failed to load news');
        }
    }
    
    render() {
        this.container.innerHTML = this.news
            .map(article => this.renderArticle(article))
            .join('');
    }
    
    renderArticle(article) {
        return `
            <article class="news-card">
                <h3 class="news-card__title">${article.title}</h3>
                <p class="news-card__excerpt">${article.excerpt}</p>
                <time class="news-card__date">${article.published_date}</time>
            </article>
        `;
    }
    
    setupEventListeners() {
        this.container.addEventListener('click', this.handleClick.bind(this));
    }
    
    handleClick(event) {
        if (event.target.matches('.news-card__title')) {
            this.showArticle(event.target.closest('.news-card'));
        }
    }
    
    showError(message) {
        this.container.innerHTML = `
            <div class="error-message">
                <p>${message}</p>
            </div>
        `;
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    const newsContainer = document.querySelector('.news-container');
    if (newsContainer) {
        new NewsManager(newsContainer);
    }
});
```

## 🔄 Development Workflow

### Git Workflow

#### Branch Strategy
```bash
# Main branches
main          # Production-ready code
develop       # Integration branch for features

# Feature branches
feature/news-management
feature/event-system
feature/faculty-profiles

# Release branches
release/v1.1.0

# Hotfix branches
hotfix/critical-bug-fix
```

#### Commit Message Format
```bash
# Format: type(scope): description
feat(news): add news category filtering
fix(admin): resolve login session timeout issue
docs(api): update API documentation
style(css): improve responsive design for mobile
refactor(database): optimize query performance
test(unit): add tests for news API endpoints

# Examples
git commit -m "feat(events): add event registration system"
git commit -m "fix(ticker): resolve ticker animation on mobile"
git commit -m "docs(readme): update installation instructions"
```

#### Development Process
```bash
# 1. Create feature branch
git checkout develop
git pull origin develop
git checkout -b feature/new-feature

# 2. Make changes and commit
git add .
git commit -m "feat(scope): add new feature"

# 3. Push branch
git push origin feature/new-feature

# 4. Create pull request
# Review and merge to develop

# 5. Deploy to staging for testing

# 6. Merge to main for production
```

### Code Review Process

#### Review Checklist
- [ ] **Functionality** - Code works as expected
- [ ] **Standards** - Follows coding standards
- [ ] **Security** - No security vulnerabilities
- [ ] **Performance** - Optimized for performance
- [ ] **Testing** - Includes appropriate tests
- [ ] **Documentation** - Code is well documented
- [ ] **Accessibility** - Meets accessibility standards
- [ ] **Responsive** - Works on all devices

#### Review Guidelines
```php
// Good - Clear, documented function
/**
 * Retrieve news articles with pagination and filtering
 * 
 * @param int $limit Maximum number of articles to return
 * @param int $offset Number of articles to skip
 * @param array $filters Additional filtering options
 * @return array Array of news articles
 * @throws DatabaseException If database query fails
 */
public function getNews(int $limit = 10, int $offset = 0, array $filters = []): array
{
    $whereConditions = ['status = ?'];
    $params = ['published'];
    
    if (!empty($filters['category'])) {
        $whereConditions[] = 'category = ?';
        $params[] = $filters['category'];
    }
    
    $whereClause = implode(' AND ', $whereConditions);
    $query = "SELECT * FROM news WHERE {$whereClause} ORDER BY published_date DESC LIMIT ? OFFSET ?";
    
    $params[] = $limit;
    $params[] = $offset;
    
    $stmt = $this->conn->prepare($query);
    $stmt->execute($params);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
```

## 🗄️ Database Development

### Schema Management

#### Migration System
```php
// migrations/001_create_news_table.php
<?php
class CreateNewsTable
{
    public function up($conn)
    {
        $sql = "
            CREATE TABLE news (
                id INT PRIMARY KEY AUTO_INCREMENT,
                title VARCHAR(255) NOT NULL,
                content TEXT NOT NULL,
                excerpt VARCHAR(500),
                category ENUM('general', 'academic', 'research') DEFAULT 'general',
                status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ";
        $conn->exec($sql);
    }
    
    public function down($conn)
    {
        $conn->exec("DROP TABLE IF EXISTS news");
    }
}
```

#### Database Seeding
```php
// seeds/NewsSeeder.php
<?php
class NewsSeeder
{
    public function run($conn)
    {
        $news = [
            [
                'title' => 'Welcome to GPCET',
                'content' => 'Welcome to our new website...',
                'excerpt' => 'Brief welcome message',
                'category' => 'general',
                'status' => 'published'
            ],
            // More seed data...
        ];
        
        $stmt = $conn->prepare("INSERT INTO news (title, content, excerpt, category, status) VALUES (?, ?, ?, ?, ?)");
        
        foreach ($news as $article) {
            $stmt->execute([
                $article['title'],
                $article['content'],
                $article['excerpt'],
                $article['category'],
                $article['status']
            ]);
        }
    }
}
```

### Query Optimization

#### Efficient Queries
```php
// Good - Using indexes and limits
public function getRecentNews($limit = 5)
{
    $query = "
        SELECT id, title, excerpt, published_date 
        FROM news 
        WHERE status = 'published' 
        ORDER BY published_date DESC 
        LIMIT ?
    ";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Good - Using JOINs efficiently
public function getFacultyWithDepartments()
{
    $query = "
        SELECT f.name, f.designation, d.name as department_name
        FROM faculty f
        INNER JOIN departments d ON f.department_id = d.id
        WHERE f.status = 'active' AND d.status = 'active'
        ORDER BY d.name, f.name
    ";
    return $this->conn->query($query)->fetchAll();
}
```

## 🎨 Frontend Development

### Component Development

#### Reusable Components
```javascript
// components/Card.js
class Card {
    constructor(data, container) {
        this.data = data;
        this.container = container;
        this.element = null;
        this.render();
    }
    
    render() {
        this.element = document.createElement('div');
        this.element.className = 'card';
        this.element.innerHTML = this.template();
        this.container.appendChild(this.element);
        this.setupEventListeners();
    }
    
    template() {
        return `
            <div class="card__image-container">
                <img src="${this.data.image}" alt="${this.data.title}" class="card__image">
            </div>
            <div class="card__content">
                <h3 class="card__title">${this.data.title}</h3>
                <p class="card__excerpt">${this.data.excerpt}</p>
                <div class="card__meta">
                    <time class="card__date">${this.formatDate(this.data.date)}</time>
                    <span class="card__category">${this.data.category}</span>
                </div>
            </div>
        `;
    }
    
    setupEventListeners() {
        this.element.addEventListener('click', () => {
            this.onClick();
        });
    }
    
    onClick() {
        // Handle card click
        window.location.href = `/news/${this.data.id}`;
    }
    
    formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }
}
```

### State Management
```javascript
// utils/StateManager.js
class StateManager {
    constructor() {
        this.state = {};
        this.listeners = {};
    }
    
    setState(key, value) {
        const oldValue = this.state[key];
        this.state[key] = value;
        
        if (this.listeners[key]) {
            this.listeners[key].forEach(callback => {
                callback(value, oldValue);
            });
        }
    }
    
    getState(key) {
        return this.state[key];
    }
    
    subscribe(key, callback) {
        if (!this.listeners[key]) {
            this.listeners[key] = [];
        }
        this.listeners[key].push(callback);
    }
    
    unsubscribe(key, callback) {
        if (this.listeners[key]) {
            this.listeners[key] = this.listeners[key].filter(cb => cb !== callback);
        }
    }
}

// Usage
const stateManager = new StateManager();

// Subscribe to news updates
stateManager.subscribe('news', (newNews, oldNews) => {
    console.log('News updated:', newNews);
    renderNews(newNews);
});

// Update news state
stateManager.setState('news', newsData);
```

## 🔧 Backend Development

### API Development Patterns

#### Controller Pattern
```php
// controllers/NewsController.php
<?php
class NewsController
{
    private $newsModel;
    private $validator;
    
    public function __construct()
    {
        $this->newsModel = new NewsModel();
        $this->validator = new Validator();
    }
    
    public function index()
    {
        try {
            $filters = $this->getFilters();
            $news = $this->newsModel->getAll($filters);
            
            Response::json([
                'success' => true,
                'news' => $news,
                'total' => $this->newsModel->getCount($filters)
            ]);
        } catch (Exception $e) {
            Response::error('Failed to retrieve news', 500);
        }
    }
    
    public function store()
    {
        try {
            $data = $this->getRequestData();
            $errors = $this->validator->validate($data, $this->getValidationRules());
            
            if (!empty($errors)) {
                Response::json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $errors
                ], 400);
                return;
            }
            
            $id = $this->newsModel->create($data);
            
            Response::json([
                'success' => true,
                'message' => 'News article created successfully',
                'id' => $id
            ], 201);
        } catch (Exception $e) {
            Response::error('Failed to create news article', 500);
        }
    }
    
    private function getFilters()
    {
        return [
            'category' => $_GET['category'] ?? null,
            'status' => $_GET['status'] ?? 'published',
            'limit' => (int)($_GET['limit'] ?? 10),
            'offset' => (int)($_GET['offset'] ?? 0)
        ];
    }
    
    private function getValidationRules()
    {
        return [
            'title' => 'required|max:255',
            'content' => 'required',
            'category' => 'required|in:general,academic,research',
            'status' => 'required|in:draft,published,archived'
        ];
    }
}
```

#### Model Pattern
```php
// models/NewsModel.php
<?php
class NewsModel extends BaseModel
{
    protected $table = 'news';
    protected $fillable = ['title', 'content', 'excerpt', 'category', 'status', 'featured'];
    
    public function getAll($filters = [])
    {
        $query = "SELECT * FROM {$this->table}";
        $conditions = [];
        $params = [];
        
        if (!empty($filters['category'])) {
            $conditions[] = 'category = ?';
            $params[] = $filters['category'];
        }
        
        if (!empty($filters['status'])) {
            $conditions[] = 'status = ?';
            $params[] = $filters['status'];
        }
        
        if (!empty($conditions)) {
            $query .= ' WHERE ' . implode(' AND ', $conditions);
        }
        
        $query .= ' ORDER BY created_at DESC';
        
        if (!empty($filters['limit'])) {
            $query .= ' LIMIT ?';
            $params[] = $filters['limit'];
            
            if (!empty($filters['offset'])) {
                $query .= ' OFFSET ?';
                $params[] = $filters['offset'];
            }
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getFeatured($limit = 5)
    {
        $query = "
            SELECT * FROM {$this->table} 
            WHERE status = 'published' AND featured = 1 
            ORDER BY created_at DESC 
            LIMIT ?
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
```

### Validation System
```php
// utils/Validator.php
<?php
class Validator
{
    private $errors = [];
    
    public function validate($data, $rules)
    {
        $this->errors = [];
        
        foreach ($rules as $field => $rule) {
            $this->validateField($field, $data[$field] ?? null, $rule);
        }
        
        return $this->errors;
    }
    
    private function validateField($field, $value, $rules)
    {
        $ruleList = explode('|', $rules);
        
        foreach ($ruleList as $rule) {
            if (strpos($rule, ':') !== false) {
                [$ruleName, $parameter] = explode(':', $rule, 2);
            } else {
                $ruleName = $rule;
                $parameter = null;
            }
            
            $this->applyRule($field, $value, $ruleName, $parameter);
        }
    }
    
    private function applyRule($field, $value, $rule, $parameter)
    {
        switch ($rule) {
            case 'required':
                if (empty($value)) {
                    $this->errors[$field][] = "{$field} is required";
                }
                break;
                
            case 'max':
                if (strlen($value) > (int)$parameter) {
                    $this->errors[$field][] = "{$field} must not exceed {$parameter} characters";
                }
                break;
                
            case 'min':
                if (strlen($value) < (int)$parameter) {
                    $this->errors[$field][] = "{$field} must be at least {$parameter} characters";
                }
                break;
                
            case 'email':
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = "{$field} must be a valid email address";
                }
                break;
                
            case 'in':
                $options = explode(',', $parameter);
                if (!in_array($value, $options)) {
                    $this->errors[$field][] = "{$field} must be one of: " . implode(', ', $options);
                }
                break;
        }
    }
}
```

## 🧪 Testing Guidelines

### Unit Testing
```php
// tests/NewsModelTest.php
<?php
use PHPUnit\Framework\TestCase;

class NewsModelTest extends TestCase
{
    private $newsModel;
    private $testDb;
    
    protected function setUp(): void
    {
        $this->testDb = new TestDatabase();
        $this->newsModel = new NewsModel($this->testDb->getConnection());
    }
    
    public function testGetAllNews()
    {
        // Arrange
        $this->seedTestData();
        
        // Act
        $news = $this->newsModel->getAll(['limit' => 5]);
        
        // Assert
        $this->assertCount(5, $news);
        $this->assertEquals('Test News 1', $news[0]['title']);
    }
    
    public function testCreateNews()
    {
        // Arrange
        $newsData = [
            'title' => 'Test News',
            'content' => 'Test content',
            'category' => 'general',
            'status' => 'published'
        ];
        
        // Act
        $id = $this->newsModel->create($newsData);
        
        // Assert
        $this->assertIsInt($id);
        $this->assertGreaterThan(0, $id);
        
        $created = $this->newsModel->find($id);
        $this->assertEquals('Test News', $created['title']);
    }
    
    private function seedTestData()
    {
        for ($i = 1; $i <= 10; $i++) {
            $this->newsModel->create([
                'title' => "Test News {$i}",
                'content' => "Test content {$i}",
                'category' => 'general',
                'status' => 'published'
            ]);
        }
    }
}
```

### Frontend Testing
```javascript
// tests/NewsManager.test.js
describe('NewsManager', () => {
    let newsManager;
    let mockContainer;
    
    beforeEach(() => {
        mockContainer = document.createElement('div');
        document.body.appendChild(mockContainer);
        
        // Mock fetch
        global.fetch = jest.fn();
        
        newsManager = new NewsManager(mockContainer);
    });
    
    afterEach(() => {
        document.body.removeChild(mockContainer);
        jest.restoreAllMocks();
    });
    
    test('should load and render news articles', async () => {
        // Arrange
        const mockNews = [
            { id: 1, title: 'Test News 1', excerpt: 'Test excerpt 1' },
            { id: 2, title: 'Test News 2', excerpt: 'Test excerpt 2' }
        ];
        
        fetch.mockResolvedValueOnce({
            json: () => Promise.resolve({ success: true, news: mockNews })
        });
        
        // Act
        await newsManager.loadNews();
        newsManager.render();
        
        // Assert
        expect(mockContainer.querySelectorAll('.news-card')).toHaveLength(2);
        expect(mockContainer.textContent).toContain('Test News 1');
        expect(mockContainer.textContent).toContain('Test News 2');
    });
    
    test('should handle API errors gracefully', async () => {
        // Arrange
        fetch.mockRejectedValueOnce(new Error('API Error'));
        
        // Act
        await newsManager.loadNews();
        
        // Assert
        expect(mockContainer.querySelector('.error-message')).toBeTruthy();
        expect(mockContainer.textContent).toContain('Failed to load news');
    });
});
```

## 🚀 Deployment Process

### Production Deployment

#### Pre-deployment Checklist
- [ ] All tests passing
- [ ] Code reviewed and approved
- [ ] Database migrations ready
- [ ] Environment variables configured
- [ ] SSL certificate installed
- [ ] Backup created
- [ ] Monitoring configured

#### Deployment Steps
```bash
# 1. Backup current production
mysqldump -u root -p production_db > backup_$(date +%Y%m%d_%H%M%S).sql
tar -czf files_backup_$(date +%Y%m%d_%H%M%S).tar.gz /var/www/html/gpcet

# 2. Deploy new code
git pull origin main
composer install --no-dev --optimize-autoloader

# 3. Run migrations
php migrations/migrate.php

# 4. Update file permissions
chmod -R 755 .
chmod -R 777 uploads/

# 5. Clear caches
php artisan cache:clear  # If using Laravel
# Or clear any custom caches

# 6. Test deployment
curl -I https://yourdomain.com/
curl -I https://yourdomain.com/admin/

# 7. Monitor for errors
tail -f /var/log/apache2/error.log
```

#### Rollback Procedure
```bash
# If deployment fails, rollback
git checkout previous-stable-tag
mysql -u root -p production_db < backup_file.sql
```

### Environment Configuration

#### Production Environment Variables
```php
// config/production.php
<?php
return [
    'database' => [
        'host' => $_ENV['DB_HOST'],
        'name' => $_ENV['DB_NAME'],
        'user' => $_ENV['DB_USER'],
        'pass' => $_ENV['DB_PASS']
    ],
    'app' => [
        'debug' => false,
        'url' => $_ENV['APP_URL'],
        'ssl' => true
    ],
    'mail' => [
        'smtp_host' => $_ENV['SMTP_HOST'],
        'smtp_user' => $_ENV['SMTP_USER'],
        'smtp_pass' => $_ENV['SMTP_PASS']
    ]
];
```

---

**Development Guide Version**: 1.0  
**Last Updated**: February 2026  
**Target Audience**: Developers and Technical Team