// About Us Page JavaScript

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
    
    // Mobile menu toggle for about navigation
    const createMobileMenuToggle = () => {
        if (window.innerWidth <= 968) {
            const sidebar = document.querySelector('.about-sidebar');
            if (sidebar && !document.querySelector('.mobile-menu-toggle')) {
                const toggle = document.createElement('button');
                toggle.className = 'mobile-menu-toggle';
                toggle.innerHTML = '<i class="fas fa-bars"></i> Menu';
                toggle.style.cssText = `
                    display: block;
                    width: 100%;
                    padding: 1rem;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    border: none;
                    border-radius: 8px;
                    font-size: 1rem;
                    font-weight: 600;
                    cursor: pointer;
                    margin-bottom: 1rem;
                `;
                
                const nav = sidebar.querySelector('.about-nav');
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
    const currentSection = new URLSearchParams(window.location.search).get('section') || 'overview';
    document.querySelectorAll('.about-nav a').forEach(link => {
        const section = link.getAttribute('data-section');
        if (section === currentSection) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
    
    // Add click handlers for navigation links
    document.querySelectorAll('.about-nav a').forEach(link => {
        link.addEventListener('click', function(e) {
            // Show loading state
            if (contentArea) {
                contentArea.style.opacity = '0.5';
                contentArea.innerHTML = '<div style="text-align: center; padding: 3rem;"><i class="fas fa-spinner fa-spin" style="font-size: 3rem; color: #667eea;"></i><p style="margin-top: 1rem; color: #7f8c8d;">Loading...</p></div>';
            }
            
            // Scroll to top of content area
            window.scrollTo({
                top: document.querySelector('.about-main-content').offsetTop - 20,
                behavior: 'smooth'
            });
        });
    });
    
    // Add hover effects to cards
    const addCardHoverEffects = () => {
        document.querySelectorAll('.team-card, .feature-card, .contact-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    };
    
    addCardHoverEffects();
    
    // Animate statistics on scroll
    const animateStats = () => {
        const statBoxes = document.querySelectorAll('.stat-box h3');
        statBoxes.forEach(stat => {
            const text = stat.textContent;
            const number = parseInt(text.replace(/[^0-9]/g, ''));
            
            if (!isNaN(number) && number > 0) {
                let currentValue = 0;
                const increment = number / 50;
                const suffix = text.replace(/[0-9]/g, '');
                
                const timer = setInterval(() => {
                    currentValue += increment;
                    if (currentValue >= number) {
                        stat.textContent = number + suffix;
                        clearInterval(timer);
                    } else {
                        stat.textContent = Math.floor(currentValue) + suffix;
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
    
    const statsSection = document.querySelector('.stats-grid');
    if (statsSection) {
        statsObserver.observe(statsSection);
    }
    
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
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    
    // Add print functionality
    const addPrintButton = () => {
        const header = document.querySelector('.about-main-content h2');
        if (header && !document.querySelector('.print-button')) {
            const printBtn = document.createElement('button');
            printBtn.className = 'print-button';
            printBtn.innerHTML = '<i class="fas fa-print"></i> Print';
            printBtn.style.cssText = `
                float: right;
                padding: 0.5rem 1rem;
                background: #667eea;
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
});

// Print styles
const printStyles = document.createElement('style');
printStyles.textContent = `
    @media print {
        .about-sidebar,
        .main-header,
        .top-header,
        .main-footer,
        .back-to-top,
        .print-button {
            display: none !important;
        }
        
        .about-content-wrapper {
            grid-template-columns: 1fr !important;
        }
        
        .about-main-content {
            box-shadow: none !important;
            padding: 0 !important;
        }
    }
`;
document.head.appendChild(printStyles);