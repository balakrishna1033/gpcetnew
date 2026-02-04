// Admin Dashboard JavaScript
document.addEventListener('DOMContentLoaded', function() {
    loadRecentActivity();
});

async function loadRecentActivity() {
    try {
        // Load recent news
        const newsResponse = await fetch('../api/news.php?limit=5');
        const newsResult = await newsResponse.json();
        if (newsResult.success) {
            displayRecentNews(newsResult.data.news);
        }

        // Load recent events
        const eventsResponse = await fetch('../api/events.php?limit=5');
        const eventsResult = await eventsResponse.json();
        if (eventsResult.success) {
            displayRecentEvents(eventsResult.data.events);
        }

        // Load recent messages
        const messagesResponse = await fetch('../api/contact.php?limit=5');
        const messagesResult = await messagesResponse.json();
        if (messagesResult.success) {
            displayRecentMessages(messagesResult.data.messages);
        }
    } catch (error) {
        console.error('Error loading recent activity:', error);
    }
}

function displayRecentNews(news) {
    const container = document.getElementById('recent-news');
    if (!container) return;

    if (news.length === 0) {
        container.innerHTML = '<p>No recent news</p>';
        return;
    }

    container.innerHTML = news.map(item => `
        <div class="activity-item">
            <h4>${item.title}</h4>
            <p>${formatDate(item.date)} • ${item.category} • ${item.views} views</p>
        </div>
    `).join('');
}

function displayRecentEvents(events) {
    const container = document.getElementById('recent-events');
    if (!container) return;

    if (events.length === 0) {
        container.innerHTML = '<p>No upcoming events</p>';
        return;
    }

    container.innerHTML = events.map(item => `
        <div class="activity-item">
            <h4>${item.title}</h4>
            <p>${formatDate(item.date)} • ${item.location} • ${item.currentParticipants}/${item.maxParticipants || '∞'} registered</p>
        </div>
    `).join('');
}

function displayRecentMessages(messages) {
    const container = document.getElementById('recent-messages');
    if (!container) return;

    if (messages.length === 0) {
        container.innerHTML = '<p>No recent messages</p>';
        return;
    }

    container.innerHTML = messages.map(item => `
        <div class="activity-item">
            <h4>${item.subject || 'No Subject'}</h4>
            <p>From: ${item.name} (${item.email}) • ${timeAgo(item.created_at)}</p>
        </div>
    `).join('');
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

function timeAgo(dateString) {
    const now = new Date();
    const date = new Date(dateString);
    const diffInSeconds = Math.floor((now - date) / 1000);

    if (diffInSeconds < 60) return 'just now';
    if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + ' minutes ago';
    if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + ' hours ago';
    if (diffInSeconds < 2592000) return Math.floor(diffInSeconds / 86400) + ' days ago';
    return Math.floor(diffInSeconds / 2592000) + ' months ago';
}

// Utility functions for admin operations
function confirmDelete(message = 'Are you sure you want to delete this item?') {
    return confirm(message);
}

function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    const container = document.querySelector('.admin-main');
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// API helper functions
async function apiRequest(url, options = {}) {
    try {
        const response = await fetch(url, {
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            ...options
        });
        
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('API request failed:', error);
        return { success: false, message: 'Network error occurred' };
    }
}

// Form handling
function handleFormSubmit(form, apiUrl, successMessage = 'Operation completed successfully') {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Processing...';
        submitBtn.disabled = true;
        
        try {
            const result = await apiRequest(apiUrl, {
                method: 'POST',
                body: JSON.stringify(data)
            });
            
            if (result.success) {
                showAlert(successMessage, 'success');
                form.reset();
                // Optionally reload data or redirect
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showAlert(result.message, 'error');
            }
        } catch (error) {
            showAlert('An error occurred. Please try again.', 'error');
        } finally {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });
}