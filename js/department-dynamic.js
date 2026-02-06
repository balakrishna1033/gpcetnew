// Department Dynamic Page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Smooth scrolling for anchor links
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
    
    // Mobile menu toggle for department navigation
    const createMobileMenuToggle = () => {
        if (window.innerWidth <= 968) {
            const sidebar = document.querySelector('.dept-sidebar');
            if (sidebar && !document.querySelector('.mobile-menu-toggle')) {
                const toggle = document.createElement('button');
                toggle.className = 'mobile-menu-toggle';
                toggle.innerHTML = '<i class="fas fa-bars"></i> Menu';
                toggle.style.cssText = `
                    display: block;
                    width: 100%;
                    padding: 1rem;
                    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
                    color: white;
                    border: none;
                    border-radius: 8px;
                    font-size: 1rem;
                    font-weight: 600;
                    cursor: pointer;
                    margin-bottom: 1rem;
                `;
                
                const nav = sidebar.querySelector('.dept-nav');
                nav.style.display = 'none';
                
                toggle.addEventListener('click', function() {
                    if (nav.style.display === 'none') {
                        nav.style.display = 'block';
                        this.innerHTML = '<i class="fas fa-times"></i> Close';
                    } else {
                        nav.style.display = 'none';
                        this.innerHTML = '<i class="fas fa-bars"></i> Menu';
                    }
                });
                
                sidebar.insertBefore(toggle, nav);
            }
        }
    };
    
    createMobileMenuToggle();
    window.addEventListener('resize', createMobileMenuToggle);
    
    // Add loading animation to content area
    const contentArea = document.getElementById('content-area');
    if (contentArea) {
        contentArea.style.opacity = '0';
        setTimeout(() => {
            contentArea.style.transition = 'opacity 0.5s ease';
            contentArea.style.opacity = '1';
        }, 100);
    }
    
    // Highlight active section in navigation
    const currentSection = new URLSearchParams(window.location.search).get('section') || 'home';
    document.querySelectorAll('.dept-nav a').forEach(link => {
        const section = link.getAttribute('data-section');
        if (section === currentSection) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
    
    // Add click handlers for navigation links
    document.querySelectorAll('.dept-nav a').forEach(link => {
        link.addEventListener('click', function(e) {
            // Show loading state
            if (contentArea) {
                contentArea.style.opacity = '0.5';
                contentArea.innerHTML = '<div style="text-align: center; padding: 3rem;"><i class="fas fa-spinner fa-spin" style="font-size: 3rem; color: #3498db;"></i><p style="margin-top: 1rem; color: #7f8c8d;">Loading...</p></div>';
            }
            
            // Scroll to top of content area
            window.scrollTo({
                top: document.querySelector('.dept-main-content').offsetTop - 20,
                behavior: 'smooth'
            });
        });
    });
    
    // Add hover effects to cards
    const addCardHoverEffects = () => {
        document.querySelectorAll('.faculty-card, .lab-card, .resource-item').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    };
    
    addCardHoverEffects();
    
    // Lazy load images
    const lazyLoadImages = () => {
        const images = document.querySelectorAll('img[data-src]');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    observer.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    };
    
    lazyLoadImages();
    
    // Add print functionality
    const addPrintButton = () => {
        const header = document.querySelector('.dept-main-content h2');
        if (header && !document.querySelector('.print-button')) {
            const printBtn = document.createElement('button');
            printBtn.className = 'print-button';
            printBtn.innerHTML = '<i class="fas fa-print"></i> Print';
            printBtn.style.cssText = `
                float: right;
                padding: 0.5rem 1rem;
                background: #3498db;
                color: white;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                font-size: 0.9rem;
            `;
            printBtn.addEventListener('click', () => window.print());
            header.appendChild(printBtn);
        }
    };
    
    addPrintButton();
    
    // Add back to top button
    const backToTop = document.createElement('button');
    backToTop.innerHTML = '<i class="fas fa-arrow-up"></i>';
    backToTop.className = 'back-to-top';
    backToTop.style.cssText = `
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        z-index: 1000;
        transition: all 0.3s ease;
    `;
    
    backToTop.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTop.style.display = 'flex';
        } else {
            backToTop.style.display = 'none';
        }
    });
    
    document.body.appendChild(backToTop);
    
    // Add search functionality (if search box exists)
    const searchBox = document.querySelector('.search-box');
    if (searchBox) {
        searchBox.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const contentItems = document.querySelectorAll('.content-section p, .content-section li, .content-section h3, .content-section h4');
            
            contentItems.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    item.style.backgroundColor = searchTerm ? '#fff3cd' : '';
                } else {
                    item.style.backgroundColor = '';
                }
            });
        });
    }
    
    // Add animation to statistics cards
    const animateStats = () => {
        const statCards = document.querySelectorAll('.stat-card h3');
        statCards.forEach(stat => {
            const finalValue = parseInt(stat.textContent);
            if (!isNaN(finalValue)) {
                let currentValue = 0;
                const increment = finalValue / 50;
                const timer = setInterval(() => {
                    currentValue += increment;
                    if (currentValue >= finalValue) {
                        stat.textContent = finalValue;
                        clearInterval(timer);
                    } else {
                        stat.textContent = Math.floor(currentValue);
                    }
                }, 30);
            }
        });
    };
    
    // Trigger animation when stats are in viewport
    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateStats();
                statsObserver.unobserve(entry.target);
            }
        });
    });
    
    const statsSection = document.querySelector('.stats-cards');
    if (statsSection) {
        statsObserver.observe(statsSection);
    }
});

// Print styles
const printStyles = document.createElement('style');
printStyles.textContent = `
    @media print {
        .dept-sidebar,
        .main-header,
        .top-header,
        .main-footer,
        .back-to-top,
        .print-button {
            display: none !important;
        }
        
        .dept-content-wrapper {
            grid-template-columns: 1fr !important;
        }
        
        .dept-main-content {
            box-shadow: none !important;
            padding: 0 !important;
        }
    }
`;
document.head.appendChild(printStyles);