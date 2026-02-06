// Mobile Navigation Toggle
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
});

// Dropdown functionality for mobile
function initializeDropdowns() {
    const dropdowns = document.querySelectorAll('.dropdown');
    
    dropdowns.forEach(dropdown => {
        const toggle = dropdown.querySelector('.dropdown-toggle');
        const menu = dropdown.querySelector('.dropdown-menu');
        
        if (toggle && menu) {
            toggle.addEventListener('click', (e) => {
                // On mobile, prevent default and toggle dropdown
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    dropdown.classList.toggle('active');
                    
                    // Close other dropdowns
                    dropdowns.forEach(otherDropdown => {
                        if (otherDropdown !== dropdown) {
                            otherDropdown.classList.remove('active');
                        }
                    });
                }
            });
        }
    });
}

// Close mobile menu when clicking on a link (except dropdown toggles)
document.querySelectorAll('.nav-link:not(.dropdown-toggle)').forEach(n => n.addEventListener('click', () => {
    hamburger.classList.remove('active');
    navMenu.classList.remove('active');
    // Close all dropdowns
    document.querySelectorAll('.dropdown').forEach(dropdown => {
        dropdown.classList.remove('active');
    });
}));

// Close dropdowns when clicking outside
document.addEventListener('click', (e) => {
    if (!e.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown').forEach(dropdown => {
            dropdown.classList.remove('active');
        });
    }
});

// Handle window resize
window.addEventListener('resize', () => {
    if (window.innerWidth > 768) {
        // Close mobile menu and dropdowns on desktop
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
        document.querySelectorAll('.dropdown').forEach(dropdown => {
            dropdown.classList.remove('active');
        });
    }
});

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Animated counters for hero stats
function animateCounter(element, target, duration = 2000) {
    let start = 0;
    const increment = target / (duration / 16);
    
    const timer = setInterval(() => {
        start += increment;
        element.textContent = Math.floor(start);
        
        if (start >= target) {
            element.textContent = target;
            clearInterval(timer);
        }
    }, 16);
}

// Initialize counters when page loads
window.addEventListener('load', () => {
    animateCounter(document.getElementById('students-count'), 5000);
    animateCounter(document.getElementById('faculty-count'), 250);
    animateCounter(document.getElementById('programs-count'), 15);
});

// API Configuration
const API_BASE_URL = 'api/';

// Global data storage
let departments = [];
let newsData = [];
let banners = [];
let currentSlide = 0;
let slideInterval;

// API Functions
async function fetchDepartments() {
    try {
        const response = await fetch(API_BASE_URL + 'departments.php');
        const result = await response.json();
        if (result.success) {
            departments = result.data;
            return departments;
        } else {
            console.error('Failed to fetch departments:', result.message);
            return [];
        }
    } catch (error) {
        console.error('Error fetching departments:', error);
        return [];
    }
}

async function fetchNews(limit = 3) {
    try {
        const response = await fetch(API_BASE_URL + `news.php?limit=${limit}&featured=true`);
        const result = await response.json();
        if (result.success) {
            newsData = result.data.news;
            return newsData;
        } else {
            console.error('Failed to fetch news:', result.message);
            return [];
        }
    } catch (error) {
        console.error('Error fetching news:', error);
        return [];
    }
}

async function submitContactForm(formData) {
    try {
        const response = await fetch(API_BASE_URL + 'contact.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('Error submitting contact form:', error);
        return { success: false, message: 'Network error occurred' };
    }
}

async function fetchBanners() {
    try {
        const response = await fetch(API_BASE_URL + 'banners.php?active_only=true');
        const result = await response.json();
        if (result.success) {
            banners = result.data;
            return banners;
        } else {
            console.error('Failed to fetch banners:', result.message);
            return [];
        }
    } catch (error) {
        console.error('Error fetching banners:', error);
        return [];
    }
}

async function subscribeNewsletter(email, name = '') {
    try {
        const response = await fetch(API_BASE_URL + 'newsletter.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ email, name })
        });
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('Error subscribing to newsletter:', error);
        return { success: false, message: 'Network error occurred' };
    }
}

// Load banners dynamically
async function loadBanners() {
    const bannersData = await fetchBanners();
    
    if (bannersData.length === 0) {
        // Fallback to static hero if no banners
        showStaticHero();
        return;
    }
    
    const slidesContainer = document.getElementById('banner-slides');
    const dotsContainer = document.getElementById('slider-dots');
    
    if (!slidesContainer || !dotsContainer) return;
    
    // Clear existing content
    slidesContainer.innerHTML = '';
    dotsContainer.innerHTML = '';
    
    // Create slides
    bannersData.forEach((banner, index) => {
        // Create slide
        const slide = document.createElement('div');
        slide.className = `slide ${index === 0 ? 'active' : ''}`;
        slide.style.backgroundImage = `url(${banner.image_url})`;
        
        slide.innerHTML = `
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <h1 class="slide-title">${banner.title}</h1>
                ${banner.subtitle ? `<h2 class="slide-subtitle">${banner.subtitle}</h2>` : ''}
                ${banner.description ? `<p class="slide-description">${banner.description}</p>` : ''}
                ${banner.button_text && banner.button_url ? 
                    `<div class="slide-buttons">
                        <a href="${banner.button_url}" class="btn btn-primary">${banner.button_text}</a>
                    </div>` : ''
                }
            </div>
        `;
        
        slidesContainer.appendChild(slide);
        
        // Create dot
        const dot = document.createElement('button');
        dot.className = `slider-dot ${index === 0 ? 'active' : ''}`;
        dot.setAttribute('aria-label', `Go to slide ${index + 1}`);
        dot.addEventListener('click', () => goToSlide(index));
        dotsContainer.appendChild(dot);
    });
    
    // Initialize slider if more than one banner
    if (bannersData.length > 1) {
        initializeSlider();
    }
}

function showStaticHero() {
    const heroSlider = document.querySelector('.hero-slider');
    if (heroSlider) {
        heroSlider.innerHTML = `
            <div class="static-hero">
                <div class="hero-content">
                    <h1>Pioneering Innovative Education</h1>
                    <p>GPCET - Excellence in technical education, innovation, and research</p>
                    <div class="hero-buttons">
                        <a href="#admissions" class="btn btn-primary">Apply Now</a>
                        <a href="#about" class="btn btn-secondary">Learn More</a>
                    </div>
                </div>
            </div>
        `;
    }
}

function initializeSlider() {
    const prevBtn = document.getElementById('prev-slide');
    const nextBtn = document.getElementById('next-slide');
    
    if (prevBtn && nextBtn) {
        prevBtn.addEventListener('click', () => {
            goToSlide(currentSlide - 1);
        });
        
        nextBtn.addEventListener('click', () => {
            goToSlide(currentSlide + 1);
        });
    }
    
    // Auto-play slider
    startAutoPlay();
    
    // Pause on hover
    const sliderContainer = document.querySelector('.slider-container');
    if (sliderContainer) {
        sliderContainer.addEventListener('mouseenter', stopAutoPlay);
        sliderContainer.addEventListener('mouseleave', startAutoPlay);
    }
}

function goToSlide(index) {
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.slider-dot');
    
    if (slides.length === 0) return;
    
    // Handle wrap-around
    if (index >= slides.length) {
        index = 0;
    } else if (index < 0) {
        index = slides.length - 1;
    }
    
    // Update current slide
    currentSlide = index;
    
    // Update slides
    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === index);
    });
    
    // Update dots
    dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === index);
    });
}

function startAutoPlay() {
    stopAutoPlay(); // Clear any existing interval
    slideInterval = setInterval(() => {
        goToSlide(currentSlide + 1);
    }, 5000); // Change slide every 5 seconds
}

function stopAutoPlay() {
    if (slideInterval) {
        clearInterval(slideInterval);
        slideInterval = null;
    }
}

// Load departments dynamically
async function loadDepartments() {
    const departmentsGrid = document.getElementById('departments-grid');
    
    if (!departmentsGrid) return;
    
    const depts = await fetchDepartments();
    
    depts.forEach(dept => {
        const deptCard = document.createElement('div');
        deptCard.className = 'department-card';
        deptCard.innerHTML = `
            <img src="${dept.image}" alt="${dept.name}" loading="lazy">
            <div class="department-card-content">
                <h3>${dept.name}</h3>
                <p>${dept.description}</p>
                <div class="dept-stats">
                    <span><i class="fas fa-users"></i> ${dept.students} Students</span>
                    <span><i class="fas fa-chalkboard-teacher"></i> ${dept.faculty} Faculty</span>
                </div>
            </div>
        `;
        departmentsGrid.appendChild(deptCard);
    });
}

// Load news dynamically
async function loadNews() {
    const newsGrid = document.getElementById('news-grid');
    
    if (!newsGrid) return;
    
    const news = await fetchNews(3);
    
    news.forEach(newsItem => {
        const newsCard = document.createElement('div');
        newsCard.className = 'news-card';
        newsCard.innerHTML = `
            <div class="news-card-content">
                <div class="news-date">${formatDate(newsItem.date)}</div>
                <h3>${newsItem.title}</h3>
                <p>${newsItem.excerpt}</p>
                <div class="news-meta">
                    <span class="news-category">${newsItem.category}</span>
                    <span class="news-author">By ${newsItem.author}</span>
                </div>
            </div>
        `;
        newsGrid.appendChild(newsCard);
    });
}

// Format date helper function
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

// Contact form handling
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                name: this.querySelector('input[type="text"]').value,
                email: this.querySelector('input[type="email"]').value,
                message: this.querySelector('textarea').value
            };
            
            // Simple validation
            if (!formData.name || !formData.email || !formData.message) {
                alert('Please fill in all fields');
                return;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            
            try {
                const result = await submitContactForm(formData);
                
                if (result.success) {
                    alert('Thank you for your message! We will get back to you soon.');
                    this.reset();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('An error occurred. Please try again later.');
            } finally {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        });
    }
});

// Navbar background change on scroll
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 100) {
        navbar.style.background = 'rgba(255, 255, 255, 0.98)';
        navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
    } else {
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
        navbar.style.boxShadow = 'none';
    }
});

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Initialize animations and dynamic content when DOM is loaded
document.addEventListener('DOMContentLoaded', async () => {
    // Initialize dropdown functionality
    initializeDropdowns();
    
    // Initialize news ticker
    initializeNewsTicker();
    
    await loadBanners();
    await loadDepartments();
    await loadNews();
    
    // Observe elements for animations
    document.querySelectorAll('.feature, .department-card, .news-card, .admission-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});

// News Ticker Functionality
function initializeNewsTicker() {
    const tickerText = document.getElementById('ticker-text');
    const pauseBtn = document.getElementById('ticker-pause');
    let isPaused = false;
    
    if (pauseBtn && tickerText) {
        pauseBtn.addEventListener('click', () => {
            isPaused = !isPaused;
            
            if (isPaused) {
                tickerText.classList.add('paused');
                pauseBtn.innerHTML = '<i class="fas fa-play"></i>';
                pauseBtn.title = 'Play';
            } else {
                tickerText.classList.remove('paused');
                pauseBtn.innerHTML = '<i class="fas fa-pause"></i>';
                pauseBtn.title = 'Pause';
            }
        });
    }
    
    // Load dynamic ticker content
    loadTickerNews();
}

// Load ticker news from API
async function loadTickerNews() {
    try {
        const response = await fetch(API_BASE_URL + 'ticker.php?active_only=true&limit=10');
        const result = await response.json();
        
        if (result.success && result.data.length > 0) {
            const tickerText = document.getElementById('ticker-text');
            if (tickerText) {
                // Clear existing content
                tickerText.innerHTML = '';
                
                // Add ticker items
                result.data.forEach(item => {
                    const tickerItem = document.createElement('span');
                    tickerItem.className = 'ticker-item';
                    tickerItem.textContent = item.text;
                    tickerText.appendChild(tickerItem);
                });
            }
        }
    } catch (error) {
        console.log('Using default ticker content - API not available');
        // Keep the default ticker content if API fails
    }
}

// Search functionality (can be extended)
function searchContent(query) {
    // This is a basic search implementation
    // In a real application, you would implement more sophisticated search
    const searchResults = [];
    
    // Search in departments
    departments.forEach(dept => {
        if (dept.name.toLowerCase().includes(query.toLowerCase()) || 
            dept.description.toLowerCase().includes(query.toLowerCase())) {
            searchResults.push({
                type: 'department',
                title: dept.name,
                content: dept.description
            });
        }
    });
    
    // Search in news
    newsData.forEach(news => {
        if (news.title.toLowerCase().includes(query.toLowerCase()) || 
            news.content.toLowerCase().includes(query.toLowerCase())) {
            searchResults.push({
                type: 'news',
                title: news.title,
                content: news.content
            });
        }
    });
    
    return searchResults;
}

// Utility function to debounce search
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