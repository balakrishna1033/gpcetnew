// News and Events Page JavaScript
class NewsEventsManager {
    constructor() {
        this.newsData = [];
        this.eventsData = [];
        this.filteredNews = [];
        this.filteredEvents = [];
        this.currentNewsPage = 1;
        this.newsPerPage = 6;
        this.currentView = 'grid';
        this.currentEventView = 'cards';
        this.init();
    }

    async init() {
        await this.loadData();
        this.setupEventListeners();
        this.renderNews();
        this.renderEvents();
    }

    async loadData() {
        try {
            // Fetch news
            const newsResponse = await fetch('../api/news.php');
            const newsResult = await newsResponse.json();
            if (newsResult.success) {
                this.newsData = newsResult.data.news || [];
            }
            
            // Fetch events
            const eventsResponse = await fetch('../api/events.php');
            const eventsResult = await eventsResponse.json();
            if (eventsResult.success) {
                this.eventsData = eventsResult.data.events || [];
            }
            
            this.filteredNews = [...this.newsData];
            this.filteredEvents = [...this.eventsData];
            
        } catch (error) {
            console.error('Error loading data:', error);
            // Fallback to static data if API fails
            this.loadFallbackData();
        }
    }

    loadFallbackData() {
        this.newsData = [
            {
                id: 1,
                title: "New AI Research Lab Inaugurated",
                content: "State-of-the-art artificial intelligence research facility opens with advanced computing resources.",
                date: "2024-01-15",
                category: "research",
                image: "https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=400&h=200&fit=crop",
                author: "Dr. Sarah Johnson"
            },
            {
                id: 2,
                title: "Students Win National Robotics Competition",
                content: "Our robotics team secured first place in the National Engineering Competition 2024.",
                date: "2024-01-10",
                category: "achievement",
                image: "https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=400&h=200&fit=crop",
                author: "Prof. Michael Chen"
            }
        ];

        this.eventsData = [
            {
                id: 1,
                title: "Annual Tech Fest 2024",
                description: "Three-day technical festival featuring competitions, workshops, and industry talks",
                date: "2024-03-15",
                endDate: "2024-03-17",
                location: "Main Campus",
                category: "festival",
                registrationOpen: true
            }
        ];

        this.filteredNews = [...this.newsData];
        this.filteredEvents = [...this.eventsData];
    }

    setupEventListeners() {
        // Search functionality
        const searchInput = document.getElementById('search-input');
        searchInput.addEventListener('input', this.debounce((e) => {
            this.handleSearch(e.target.value);
        }, 300));

        // Filter tabs
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                this.handleFilterTab(e.target.dataset.filter);
            });
        });

        // Category filter
        const categoryFilter = document.getElementById('category-filter');
        categoryFilter.addEventListener('change', (e) => {
            this.handleCategoryFilter(e.target.value);
        });

        // View toggle for news
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const view = e.target.closest('.view-btn').dataset.view;
                if (e.target.closest('.section-header')) {
                    this.handleViewToggle(view);
                } else if (e.target.closest('.event-view-toggle')) {
                    this.handleEventViewToggle(view);
                }
            });
        });

        // Load more news
        const loadMoreBtn = document.getElementById('load-more-news');
        loadMoreBtn.addEventListener('click', () => {
            this.loadMoreNews();
        });

        // Newsletter subscription
        const newsletterForm = document.getElementById('newsletter-form');
        newsletterForm.addEventListener('submit', (e) => {
            this.handleNewsletterSubscription(e);
        });
    }

    handleSearch(query) {
        const searchTerm = query.toLowerCase().trim();
        
        this.filteredNews = this.newsData.filter(item => 
            item.title.toLowerCase().includes(searchTerm) ||
            item.content.toLowerCase().includes(searchTerm) ||
            item.category.toLowerCase().includes(searchTerm)
        );

        this.filteredEvents = this.eventsData.filter(item =>
            item.title.toLowerCase().includes(searchTerm) ||
            item.description.toLowerCase().includes(searchTerm) ||
            item.category.toLowerCase().includes(searchTerm)
        );

        this.currentNewsPage = 1;
        this.renderNews();
        this.renderEvents();
    }

    handleFilterTab(filter) {
        // Update active tab
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector(`[data-filter="${filter}"]`).classList.add('active');

        // Show/hide sections based on filter
        const newsSection = document.querySelector('.news-section');
        const eventsSection = document.querySelector('.events-section');

        switch(filter) {
            case 'all':
                newsSection.style.display = 'block';
                eventsSection.style.display = 'block';
                break;
            case 'news':
                newsSection.style.display = 'block';
                eventsSection.style.display = 'none';
                break;
            case 'events':
                newsSection.style.display = 'none';
                eventsSection.style.display = 'block';
                break;
        }
    }

    handleCategoryFilter(category) {
        if (category === 'all') {
            this.filteredNews = [...this.newsData];
            this.filteredEvents = [...this.eventsData];
        } else {
            this.filteredNews = this.newsData.filter(item => 
                item.category.toLowerCase() === category.toLowerCase()
            );
            this.filteredEvents = this.eventsData.filter(item =>
                item.category.toLowerCase() === category.toLowerCase()
            );
        }

        this.currentNewsPage = 1;
        this.renderNews();
        this.renderEvents();
    }

    handleViewToggle(view) {
        this.currentView = view;
        
        // Update active button
        document.querySelectorAll('.section-header .view-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector(`[data-view="${view}"]`).classList.add('active');

        this.renderNews();
    }

    handleEventViewToggle(view) {
        this.currentEventView = view;
        
        // Update active button
        document.querySelectorAll('.event-view-toggle .view-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector(`.event-view-toggle [data-view="${view}"]`).classList.add('active');

        this.renderEvents();
    }

    renderNews() {
        const container = document.getElementById('news-container');
        const startIndex = 0;
        const endIndex = this.currentNewsPage * this.newsPerPage;
        const newsToShow = this.filteredNews.slice(startIndex, endIndex);

        container.className = `news-container ${this.currentView}-view`;
        container.innerHTML = '';

        if (newsToShow.length === 0) {
            container.innerHTML = '<div class="no-results">No news found matching your criteria.</div>';
            return;
        }

        newsToShow.forEach(news => {
            const newsElement = this.createNewsElement(news);
            container.appendChild(newsElement);
        });

        // Update load more button
        const loadMoreBtn = document.getElementById('load-more-news');
        if (endIndex >= this.filteredNews.length) {
            loadMoreBtn.style.display = 'none';
        } else {
            loadMoreBtn.style.display = 'block';
        }
    }

    createNewsElement(news) {
        const newsElement = document.createElement('div');
        newsElement.className = 'news-item';
        
        const formattedDate = this.formatDate(news.date);
        const categoryClass = news.category.toLowerCase().replace(/\s+/g, '-');

        if (this.currentView === 'grid') {
            newsElement.innerHTML = `
                <div class="news-card">
                    <div class="news-image">
                        <img src="${news.image}" alt="${news.title}" loading="lazy">
                        <div class="news-category ${categoryClass}">${news.category}</div>
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span class="news-date"><i class="fas fa-calendar"></i> ${formattedDate}</span>
                            <span class="news-author"><i class="fas fa-user"></i> ${news.author}</span>
                        </div>
                        <h3>${news.title}</h3>
                        <p>${news.content}</p>
                        <a href="#" class="read-more" data-id="${news.id}">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            `;
        } else {
            newsElement.innerHTML = `
                <div class="news-list-item">
                    <div class="news-list-image">
                        <img src="${news.image}" alt="${news.title}" loading="lazy">
                    </div>
                    <div class="news-list-content">
                        <div class="news-meta">
                            <span class="news-category ${categoryClass}">${news.category}</span>
                            <span class="news-date">${formattedDate}</span>
                        </div>
                        <h3>${news.title}</h3>
                        <p>${news.content}</p>
                        <div class="news-list-footer">
                            <span class="news-author">By ${news.author}</span>
                            <a href="#" class="read-more" data-id="${news.id}">Read More</a>
                        </div>
                    </div>
                </div>
            `;
        }

        return newsElement;
    }

    renderEvents() {
        const container = document.getElementById('events-container');
        container.className = `events-container ${this.currentEventView}-view`;
        container.innerHTML = '';

        if (this.filteredEvents.length === 0) {
            container.innerHTML = '<div class="no-results">No events found matching your criteria.</div>';
            return;
        }

        if (this.currentEventView === 'cards') {
            this.renderEventCards(container);
        } else {
            this.renderEventTimeline(container);
        }
    }

    renderEventCards(container) {
        this.filteredEvents.forEach(event => {
            const eventElement = document.createElement('div');
            eventElement.className = 'event-card';
            
            const startDate = this.formatDate(event.date);
            const endDate = event.endDate ? this.formatDate(event.endDate) : null;
            const dateRange = endDate ? `${startDate} - ${endDate}` : startDate;
            const isUpcoming = new Date(event.date) > new Date();
            const categoryClass = event.category.toLowerCase().replace(/\s+/g, '-');

            eventElement.innerHTML = `
                <div class="event-header">
                    <div class="event-date">
                        <div class="event-day">${new Date(event.date).getDate()}</div>
                        <div class="event-month">${new Date(event.date).toLocaleDateString('en-US', { month: 'short' })}</div>
                    </div>
                    <div class="event-status ${isUpcoming ? 'upcoming' : 'past'}">
                        ${isUpcoming ? 'Upcoming' : 'Past'}
                    </div>
                </div>
                <div class="event-content">
                    <div class="event-category ${categoryClass}">${event.category}</div>
                    <h3>${event.title}</h3>
                    <p>${event.description}</p>
                    <div class="event-details">
                        <div class="event-detail">
                            <i class="fas fa-calendar-alt"></i>
                            <span>${dateRange}</span>
                        </div>
                        <div class="event-detail">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>${event.location}</span>
                        </div>
                    </div>
                    ${event.registrationOpen ? 
                        '<button class="btn btn-primary event-register" data-id="' + event.id + '">Register Now</button>' :
                        '<button class="btn btn-secondary" disabled>Registration Closed</button>'
                    }
                </div>
            `;

            container.appendChild(eventElement);
        });
    }

    renderEventTimeline(container) {
        const timeline = document.createElement('div');
        timeline.className = 'events-timeline';

        this.filteredEvents
            .sort((a, b) => new Date(a.date) - new Date(b.date))
            .forEach((event, index) => {
                const timelineItem = document.createElement('div');
                timelineItem.className = 'timeline-item';
                
                const startDate = this.formatDate(event.date);
                const isUpcoming = new Date(event.date) > new Date();

                timelineItem.innerHTML = `
                    <div class="timeline-marker ${isUpcoming ? 'upcoming' : 'past'}"></div>
                    <div class="timeline-content">
                        <div class="timeline-date">${startDate}</div>
                        <h4>${event.title}</h4>
                        <p>${event.description}</p>
                        <div class="timeline-meta">
                            <span><i class="fas fa-map-marker-alt"></i> ${event.location}</span>
                            <span class="event-category">${event.category}</span>
                        </div>
                    </div>
                `;

                timeline.appendChild(timelineItem);
            });

        container.appendChild(timeline);
    }

    loadMoreNews() {
        this.currentNewsPage++;
        this.renderNews();
    }

    handleNewsletterSubscription(e) {
        e.preventDefault();
        const email = e.target.querySelector('input[type="email"]').value;
        const name = e.target.querySelector('input[name="name"]')?.value || '';
        
        // Show loading state
        const submitBtn = e.target.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Subscribing...';
        submitBtn.disabled = true;
        
        // Submit to API
        fetch('../api/newsletter.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ email, name })
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('Thank you for subscribing! Please check your email for verification.');
                e.target.reset();
            } else {
                alert('Error: ' + result.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again later.');
        })
        .finally(() => {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        });
    }

    formatDate(dateString) {
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return new Date(dateString).toLocaleDateString('en-US', options);
    }

    debounce(func, wait) {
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
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new NewsEventsManager();
});

// Event delegation for dynamic content
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('read-more')) {
        e.preventDefault();
        const newsId = e.target.dataset.id;
        // Open news detail (you can implement a modal or redirect to detail page)
        window.open(`news-detail.php?id=${newsId}`, '_blank');
    }

    if (e.target.classList.contains('event-register')) {
        e.preventDefault();
        const eventId = e.target.dataset.id;
        // Open registration modal or form
        openEventRegistration(eventId);
    }
});

// Event registration function
function openEventRegistration(eventId) {
    // Create a simple registration form modal
    const modal = document.createElement('div');
    modal.className = 'registration-modal';
    modal.innerHTML = `
        <div class="modal-content">
            <div class="modal-header">
                <h3>Event Registration</h3>
                <button class="close-modal">&times;</button>
            </div>
            <form id="registration-form">
                <input type="hidden" name="event_id" value="${eventId}">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone">
                </div>
                <div class="form-group">
                    <label>Student ID</label>
                    <input type="text" name="student_id">
                </div>
                <div class="form-group">
                    <label>Department</label>
                    <select name="department">
                        <option value="">Select Department</option>
                        <option value="CSE">Computer Science & Engineering</option>
                        <option value="MECH">Mechanical Engineering</option>
                        <option value="EEE">Electrical & Electronics Engineering</option>
                        <option value="CIVIL">Civil Engineering</option>
                        <option value="ECE">Electronics & Communication Engineering</option>
                        <option value="CHEM">Chemical Engineering</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Year of Study</label>
                    <select name="year_of_study">
                        <option value="">Select Year</option>
                        <option value="1">1st Year</option>
                        <option value="2">2nd Year</option>
                        <option value="3">3rd Year</option>
                        <option value="4">4th Year</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Handle form submission
    const form = modal.querySelector('#registration-form');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        
        try {
            const response = await fetch('../api/events.php?action=register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Registration successful! You will receive a confirmation email shortly.');
                document.body.removeChild(modal);
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred. Please try again later.');
        }
    });
    
    // Handle modal close
    modal.querySelector('.close-modal').addEventListener('click', () => {
        document.body.removeChild(modal);
    });
    
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            document.body.removeChild(modal);
        }
    });
}