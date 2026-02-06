# GPCET Website - Frontend Guide

## 📋 Table of Contents

1. [Frontend Overview](#frontend-overview)
2. [Architecture](#architecture)
3. [File Structure](#file-structure)
4. [HTML Structure](#html-structure)
5. [CSS Architecture](#css-architecture)
6. [JavaScript Functionality](#javascript-functionality)
7. [Responsive Design](#responsive-design)
8. [Components](#components)
9. [Customization](#customization)
10. [Performance](#performance)

## 🌐 Frontend Overview

The GPCET website frontend is built with modern web technologies focusing on performance, accessibility, and user experience. It features a responsive design that works seamlessly across all devices.

### Key Features
- **Responsive Design** - Mobile-first approach
- **Modern CSS** - Flexbox and Grid layouts
- **Interactive JavaScript** - Dynamic content loading
- **Accessibility** - WCAG 2.1 compliant
- **Performance** - Optimized loading and rendering
- **SEO Friendly** - Semantic HTML structure

### Technology Stack
- **HTML5** - Semantic markup
- **CSS3** - Modern styling with custom properties
- **Vanilla JavaScript** - No framework dependencies
- **Font Awesome** - Icon library
- **Google Fonts** - Typography

## 🏗️ Architecture

### Design Pattern
The frontend follows a **component-based architecture** with reusable elements:

```
Frontend Architecture
├── Layout Components
│   ├── Header (Logo, Navigation, Contact Info)
│   ├── Main Content Area
│   └── Footer
├── Content Components
│   ├── Banner Slider
│   ├── News Ticker
│   ├── News Cards
│   ├── Event Cards
│   └── Department Cards
└── Interactive Components
    ├── Contact Form
    ├── Newsletter Subscription
    ├── Search Functionality
    └── Modal Windows
```

### CSS Methodology
- **BEM (Block Element Modifier)** - CSS naming convention
- **Mobile-First** - Responsive design approach
- **CSS Custom Properties** - For theming and consistency
- **Modular CSS** - Component-based stylesheets

## 📁 File Structure

```
frontend/
├── index.html                 # Homepage
├── pages/                     # Static pages
│   ├── about.html            # About page
│   ├── news-events.html      # News & Events
│   ├── department.php        # Dynamic department page
│   └── departments/          # Individual department pages
│       ├── cse.html
│       ├── mechanical.html
│       ├── eee.html
│       ├── civil.html
│       ├── ece.html
│       └── chemical.html
├── styles/                    # CSS files
│   └── main.css              # Main stylesheet
├── js/                        # JavaScript files
│   ├── main.js               # Main functionality
│   └── news-events.js        # News & Events page
├── uploads/                   # Media files
│   ├── gpcet-logo.png
│   ├── naac-logo.png
│   └── nba-logo.png
└── data/                      # Static data files
    ├── departments.json
    └── news.json
```

## 📄 HTML Structure

### Semantic HTML5 Structure
```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Title - GPCET</title>
    <!-- Meta tags, CSS, and other head elements -->
</head>
<body>
    <!-- Accreditation Header -->
    <div class="accreditation-header">
        <!-- NAAC and NBA logos, contact info, social media -->
    </div>
    
    <!-- Main Header -->
    <header class="main-header">
        <!-- Logo and navigation menu -->
    </header>
    
    <!-- News Ticker -->
    <div class="news-ticker">
        <!-- Scrolling announcements -->
    </div>
    
    <!-- Main Content -->
    <main class="main-content">
        <!-- Page-specific content -->
    </main>
    
    <!-- Footer -->
    <footer class="main-footer">
        <!-- Footer content -->
    </footer>
</body>
</html>
```

### Page Templates

#### Homepage Structure
```html
<main class="main-content">
    <!-- Banner Slider -->
    <section class="banner-slider">
        <div class="slider-container">
            <!-- Dynamic banners loaded via JavaScript -->
        </div>
    </section>
    
    <!-- Welcome Section -->
    <section class="welcome-section">
        <div class="container">
            <h2>Welcome to GPCET</h2>
            <p>Excellence in Engineering Education</p>
        </div>
    </section>
    
    <!-- Departments Grid -->
    <section class="departments-section">
        <div class="container">
            <h2>Our Departments</h2>
            <div class="departments-grid">
                <!-- Department cards -->
            </div>
        </div>
    </section>
    
    <!-- Latest News -->
    <section class="news-section">
        <div class="container">
            <h2>Latest News</h2>
            <div class="news-grid">
                <!-- News cards -->
            </div>
        </div>
    </section>
    
    <!-- Newsletter Subscription -->
    <section class="newsletter-section">
        <div class="container">
            <form class="newsletter-form">
                <!-- Subscription form -->
            </form>
        </div>
    </section>
</main>
```

## 🎨 CSS Architecture

### CSS Custom Properties (Variables)
```css
:root {
    /* Colors */
    --primary-color: #2c3e50;
    --secondary-color: #3498db;
    --accent-color: #e74c3c;
    --success-color: #27ae60;
    --warning-color: #f39c12;
    --light-gray: #ecf0f1;
    --dark-gray: #7f8c8d;
    
    /* Typography */
    --font-primary: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    --font-size-base: 16px;
    --font-size-large: 1.25rem;
    --font-size-small: 0.875rem;
    --line-height-base: 1.6;
    
    /* Spacing */
    --spacing-xs: 0.5rem;
    --spacing-sm: 1rem;
    --spacing-md: 1.5rem;
    --spacing-lg: 2rem;
    --spacing-xl: 3rem;
    
    /* Breakpoints */
    --breakpoint-sm: 576px;
    --breakpoint-md: 768px;
    --breakpoint-lg: 992px;
    --breakpoint-xl: 1200px;
    
    /* Shadows */
    --shadow-light: 0 2px 4px rgba(0,0,0,0.1);
    --shadow-medium: 0 4px 8px rgba(0,0,0,0.15);
    --shadow-heavy: 0 8px 16px rgba(0,0,0,0.2);
    
    /* Transitions */
    --transition-fast: 0.2s ease;
    --transition-medium: 0.3s ease;
    --transition-slow: 0.5s ease;
}
```

### Component-Based CSS Structure
```css
/* Base Styles */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 var(--spacing-sm);
}

/* Header Component */
.main-header {
    background: white;
    box-shadow: var(--shadow-light);
    position: sticky;
    top: 0;
    z-index: 100;
}

.main-header__logo {
    height: 60px;
    width: auto;
}

.main-header__nav {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
}

/* Button Component */
.btn {
    display: inline-flex;
    align-items: center;
    gap: var(--spacing-xs);
    padding: var(--spacing-xs) var(--spacing-md);
    border: none;
    border-radius: 4px;
    font-size: var(--font-size-base);
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: var(--transition-medium);
}

.btn--primary {
    background: var(--primary-color);
    color: white;
}

.btn--primary:hover {
    background: var(--secondary-color);
    transform: translateY(-2px);
}

/* Card Component */
.card {
    background: white;
    border-radius: 8px;
    box-shadow: var(--shadow-light);
    overflow: hidden;
    transition: var(--transition-medium);
}

.card:hover {
    box-shadow: var(--shadow-medium);
    transform: translateY(-4px);
}

.card__image {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.card__content {
    padding: var(--spacing-md);
}

.card__title {
    margin: 0 0 var(--spacing-xs) 0;
    font-size: var(--font-size-large);
    color: var(--primary-color);
}

.card__text {
    margin: 0;
    color: var(--dark-gray);
    line-height: var(--line-height-base);
}
```

### Responsive Grid System
```css
/* Grid System */
.grid {
    display: grid;
    gap: var(--spacing-md);
}

.grid--2-cols {
    grid-template-columns: repeat(2, 1fr);
}

.grid--3-cols {
    grid-template-columns: repeat(3, 1fr);
}

.grid--4-cols {
    grid-template-columns: repeat(4, 1fr);
}

/* Responsive Grid */
@media (max-width: 768px) {
    .grid--2-cols,
    .grid--3-cols,
    .grid--4-cols {
        grid-template-columns: 1fr;
    }
}

@media (min-width: 769px) and (max-width: 992px) {
    .grid--3-cols,
    .grid--4-cols {
        grid-template-columns: repeat(2, 1fr);
    }
}
```

## ⚡ JavaScript Functionality

### Main JavaScript Architecture
```javascript
// main.js - Core functionality
class GPCETWebsite {
    constructor() {
        this.init();
    }
    
    init() {
        this.setupEventListeners();
        this.loadDynamicContent();
        this.initializeComponents();
    }
    
    setupEventListeners() {
        // Mobile menu toggle
        document.addEventListener('click', this.handleMenuToggle.bind(this));
        
        // Form submissions
        document.addEventListener('submit', this.handleFormSubmit.bind(this));
        
        // Scroll events
        window.addEventListener('scroll', this.handleScroll.bind(this));
    }
    
    loadDynamicContent() {
        this.loadBanners();
        this.loadNews();
        this.loadTicker();
    }
    
    initializeComponents() {
        this.initBannerSlider();
        this.initNewsTicker();
        this.initLazyLoading();
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new GPCETWebsite();
});
```

### Dynamic Content Loading
```javascript
// Load banners from API
async loadBanners() {
    try {
        const response = await fetch('/api/banners.php');
        const data = await response.json();
        
        if (data.success) {
            this.renderBanners(data.banners);
        }
    } catch (error) {
        console.error('Error loading banners:', error);
    }
}

// Render banners in slider
renderBanners(banners) {
    const container = document.querySelector('.slider-container');
    if (!container) return;
    
    container.innerHTML = banners.map(banner => `
        <div class="slide">
            <img src="${banner.image_url}" alt="${banner.title}">
            <div class="slide-content">
                <h2>${banner.title}</h2>
                <p>${banner.subtitle}</p>
                ${banner.button_text ? `
                    <a href="${banner.button_url}" class="btn btn--primary">
                        ${banner.button_text}
                    </a>
                ` : ''}
            </div>
        </div>
    `).join('');
    
    this.initBannerSlider();
}
```

### Interactive Components
```javascript
// Banner Slider
class BannerSlider {
    constructor(container) {
        this.container = container;
        this.slides = container.querySelectorAll('.slide');
        this.currentSlide = 0;
        this.autoPlayInterval = null;
        
        this.init();
    }
    
    init() {
        this.createControls();
        this.startAutoPlay();
        this.setupEventListeners();
    }
    
    createControls() {
        // Create navigation dots and arrows
        const controls = document.createElement('div');
        controls.className = 'slider-controls';
        
        // Previous/Next buttons
        controls.innerHTML = `
            <button class="slider-btn slider-btn--prev">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="slider-dots">
                ${this.slides.map((_, index) => `
                    <button class="slider-dot ${index === 0 ? 'active' : ''}" 
                            data-slide="${index}"></button>
                `).join('')}
            </div>
            <button class="slider-btn slider-btn--next">
                <i class="fas fa-chevron-right"></i>
            </button>
        `;
        
        this.container.appendChild(controls);
    }
    
    goToSlide(index) {
        this.slides[this.currentSlide].classList.remove('active');
        this.currentSlide = index;
        this.slides[this.currentSlide].classList.add('active');
        
        // Update dots
        const dots = this.container.querySelectorAll('.slider-dot');
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
        });
    }
    
    nextSlide() {
        const next = (this.currentSlide + 1) % this.slides.length;
        this.goToSlide(next);
    }
    
    startAutoPlay() {
        this.autoPlayInterval = setInterval(() => {
            this.nextSlide();
        }, 5000);
    }
}

// News Ticker
class NewsTicker {
    constructor(container) {
        this.container = container;
        this.tickerContent = container.querySelector('.ticker-content');
        this.isPlaying = true;
        
        this.init();
    }
    
    init() {
        this.loadTickerItems();
        this.createControls();
    }
    
    async loadTickerItems() {
        try {
            const response = await fetch('/api/ticker.php');
            const data = await response.json();
            
            if (data.success) {
                this.renderTickerItems(data.ticker_items);
            }
        } catch (error) {
            console.error('Error loading ticker:', error);
        }
    }
    
    renderTickerItems(items) {
        this.tickerContent.innerHTML = items
            .map(item => `<span class="ticker-item">${item.text}</span>`)
            .join(' • ');
        
        this.startAnimation();
    }
    
    startAnimation() {
        this.tickerContent.style.animation = 'scroll-left 30s linear infinite';
    }
}
```

## 📱 Responsive Design

### Breakpoint System
```css
/* Mobile First Approach */
/* Base styles for mobile (320px+) */

/* Small tablets (576px+) */
@media (min-width: 576px) {
    .container {
        max-width: 540px;
    }
}

/* Tablets (768px+) */
@media (min-width: 768px) {
    .container {
        max-width: 720px;
    }
    
    .main-header__nav {
        display: flex;
    }
    
    .mobile-menu-toggle {
        display: none;
    }
}

/* Desktop (992px+) */
@media (min-width: 992px) {
    .container {
        max-width: 960px;
    }
    
    .grid--3-cols {
        grid-template-columns: repeat(3, 1fr);
    }
}

/* Large Desktop (1200px+) */
@media (min-width: 1200px) {
    .container {
        max-width: 1140px;
    }
    
    .grid--4-cols {
        grid-template-columns: repeat(4, 1fr);
    }
}
```

### Mobile Navigation
```javascript
// Mobile menu functionality
class MobileMenu {
    constructor() {
        this.menuToggle = document.querySelector('.mobile-menu-toggle');
        this.menu = document.querySelector('.main-nav');
        this.isOpen = false;
        
        this.init();
    }
    
    init() {
        if (this.menuToggle) {
            this.menuToggle.addEventListener('click', this.toggle.bind(this));
        }
        
        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            if (this.isOpen && !this.menu.contains(e.target) && !this.menuToggle.contains(e.target)) {
                this.close();
            }
        });
    }
    
    toggle() {
        this.isOpen ? this.close() : this.open();
    }
    
    open() {
        this.menu.classList.add('menu-open');
        this.menuToggle.classList.add('active');
        this.isOpen = true;
        document.body.style.overflow = 'hidden';
    }
    
    close() {
        this.menu.classList.remove('menu-open');
        this.menuToggle.classList.remove('active');
        this.isOpen = false;
        document.body.style.overflow = '';
    }
}
```

## 🧩 Components

### Reusable Components

#### Card Component
```html
<div class="card">
    <img src="image.jpg" alt="Title" class="card__image">
    <div class="card__content">
        <h3 class="card__title">Card Title</h3>
        <p class="card__text">Card description text...</p>
        <div class="card__actions">
            <a href="#" class="btn btn--primary">Read More</a>
        </div>
    </div>
</div>
```

#### Modal Component
```html
<div class="modal" id="modal-example">
    <div class="modal__backdrop"></div>
    <div class="modal__content">
        <div class="modal__header">
            <h3 class="modal__title">Modal Title</h3>
            <button class="modal__close">&times;</button>
        </div>
        <div class="modal__body">
            <!-- Modal content -->
        </div>
        <div class="modal__footer">
            <button class="btn btn--secondary">Cancel</button>
            <button class="btn btn--primary">Confirm</button>
        </div>
    </div>
</div>
```

#### Form Component
```html
<form class="form">
    <div class="form__group">
        <label class="form__label" for="input-name">Name</label>
        <input class="form__input" type="text" id="input-name" required>
        <span class="form__error">Error message</span>
    </div>
    
    <div class="form__group">
        <label class="form__label" for="input-email">Email</label>
        <input class="form__input" type="email" id="input-email" required>
    </div>
    
    <div class="form__actions">
        <button type="submit" class="btn btn--primary">Submit</button>
    </div>
</form>
```

## 🎨 Customization

### Theme Customization
```css
/* Custom theme variables */
:root {
    /* Override default colors */
    --primary-color: #1e3a8a;      /* Custom blue */
    --secondary-color: #10b981;     /* Custom green */
    --accent-color: #f59e0b;        /* Custom orange */
    
    /* Custom fonts */
    --font-primary: 'Inter', sans-serif;
    --font-heading: 'Poppins', sans-serif;
}

/* Apply custom fonts */
h1, h2, h3, h4, h5, h6 {
    font-family: var(--font-heading);
}

body {
    font-family: var(--font-primary);
}
```

### Logo Customization
```css
/* Logo sizing and positioning */
.main-header__logo {
    height: 80px;           /* Adjust height */
    width: auto;            /* Maintain aspect ratio */
    max-width: 200px;       /* Maximum width */
}

/* Responsive logo */
@media (max-width: 768px) {
    .main-header__logo {
        height: 60px;
        max-width: 150px;
    }
}
```

### Color Scheme Customization
```css
/* Dark theme example */
.theme-dark {
    --primary-color: #1f2937;
    --secondary-color: #3b82f6;
    --background-color: #111827;
    --text-color: #f9fafb;
    --card-background: #1f2937;
}

/* Apply dark theme */
.theme-dark body {
    background: var(--background-color);
    color: var(--text-color);
}

.theme-dark .card {
    background: var(--card-background);
    color: var(--text-color);
}
```

## ⚡ Performance

### Optimization Techniques

#### Lazy Loading Images
```javascript
// Intersection Observer for lazy loading
class LazyLoader {
    constructor() {
        this.imageObserver = new IntersectionObserver(this.handleIntersection.bind(this));
        this.init();
    }
    
    init() {
        const lazyImages = document.querySelectorAll('img[data-src]');
        lazyImages.forEach(img => this.imageObserver.observe(img));
    }
    
    handleIntersection(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                this.imageObserver.unobserve(img);
            }
        });
    }
}
```

#### CSS Optimization
```css
/* Use efficient selectors */
.card { /* Good - class selector */ }
#header { /* Good - ID selector */ }
div.card { /* Avoid - unnecessary tag qualifier */ }

/* Minimize repaints and reflows */
.element {
    transform: translateX(100px); /* Better than changing left property */
    opacity: 0.5; /* Better than changing visibility */
}

/* Use CSS containment */
.card {
    contain: layout style paint;
}
```

#### JavaScript Performance
```javascript
// Debounce scroll events
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Use debounced scroll handler
window.addEventListener('scroll', debounce(handleScroll, 16));

// Efficient DOM queries
class ComponentManager {
    constructor() {
        // Cache DOM elements
        this.elements = {
            header: document.querySelector('.main-header'),
            nav: document.querySelector('.main-nav'),
            content: document.querySelector('.main-content')
        };
    }
    
    // Use cached elements instead of querying repeatedly
    updateHeader() {
        this.elements.header.classList.toggle('scrolled');
    }
}
```

### Loading Performance
```html
<!-- Preload critical resources -->
<link rel="preload" href="styles/main.css" as="style">
<link rel="preload" href="js/main.js" as="script">

<!-- Optimize font loading -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<!-- Lazy load non-critical CSS -->
<link rel="preload" href="styles/non-critical.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
```

---

**Frontend Version**: 1.0  
**Last Updated**: February 2026  
**Browser Support**: Modern browsers (Chrome 90+, Firefox 88+, Safari 14+)