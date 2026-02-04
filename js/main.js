// Mobile Navigation Toggle
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
});

// Close mobile menu when clicking on a link
document.querySelectorAll('.nav-link').forEach(n => n.addEventListener('click', () => {
    hamburger.classList.remove('active');
    navMenu.classList.remove('active');
}));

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