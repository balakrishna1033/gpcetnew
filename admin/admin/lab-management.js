// Laboratory Management JavaScript Functions

// Form validation
function validateLabForm() {
    const form = document.getElementById('labForm');
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        const formGroup = field.closest('.form-group');
        const errorMessage = formGroup.querySelector('.error-message');
        
        if (!field.value.trim()) {
            formGroup.classList.add('error');
            if (!errorMessage) {
                const error = document.createElement('div');
                error.className = 'error-message';
                error.textContent = 'This field is required';
                formGroup.appendChild(error);
            }
            isValid = false;
        } else {
            formGroup.classList.remove('error');
            if (errorMessage) {
                errorMessage.remove();
            }
            formGroup.classList.add('success');
        }
    });
    
    return isValid;
}

// Auto-save draft functionality
let autoSaveTimer;
function autoSaveDraft() {
    clearTimeout(autoSaveTimer);
    autoSaveTimer = setTimeout(() => {
        const formData = new FormData(document.getElementById('labForm'));
        const draftData = {};
        
        for (let [key, value] of formData.entries()) {
            draftData[key] = value;
        }
        
        // Include CKEditor content
        if (typeof descriptionEditor !== 'undefined') {
            draftData.description = descriptionEditor.getData();
        }
        if (typeof equipmentEditor !== 'undefined') {
            draftData.equipment = equipmentEditor.getData();
        }
        if (typeof featuresEditor !== 'undefined') {
            draftData.features = featuresEditor.getData();
        }
        
        localStorage.setItem('lab_draft', JSON.stringify(draftData));
        showNotification('Draft saved automatically', 'info');
    }, 2000);
}

// Load draft data
function loadDraft() {
    const draft = localStorage.getItem('lab_draft');
    if (draft) {
        const draftData = JSON.parse(draft);
        const form = document.getElementById('labForm');
        
        Object.keys(draftData).forEach(key => {
            const field = form.querySelector(`[name="${key}"]`);
            if (field && field.type !== 'hidden') {
                field.value = draftData[key];
            }
        });
        
        // Load CKEditor content
        setTimeout(() => {
            if (typeof descriptionEditor !== 'undefined' && draftData.description) {
                descriptionEditor.setData(draftData.description);
            }
            if (typeof equipmentEditor !== 'undefined' && draftData.equipment) {
                equipmentEditor.setData(draftData.equipment);
            }
            if (typeof featuresEditor !== 'undefined' && draftData.features) {
                featuresEditor.setData(draftData.features);
            }
        }, 1000);
        
        showNotification('Draft loaded', 'info');
    }
}

// Clear draft
function clearDraft() {
    localStorage.removeItem('lab_draft');
}

// Show notification
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i>
        ${message}
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Image preview functionality
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            let preview = document.getElementById('imagePreview');
            if (!preview) {
                preview = document.createElement('img');
                preview.id = 'imagePreview';
                preview.className = 'lab-image-preview';
                input.parentNode.appendChild(preview);
            }
            preview.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Bulk operations
function selectAllLabs() {
    const checkboxes = document.querySelectorAll('.lab-checkbox');
    const selectAll = document.getElementById('selectAll');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
    
    updateBulkActions();
}

function updateBulkActions() {
    const checkedBoxes = document.querySelectorAll('.lab-checkbox:checked');
    const bulkActions = document.getElementById('bulkActions');
    
    if (checkedBoxes.length > 0) {
        bulkActions.style.display = 'block';
        document.getElementById('selectedCount').textContent = checkedBoxes.length;
    } else {
        bulkActions.style.display = 'none';
    }
}

function bulkDelete() {
    const checkedBoxes = document.querySelectorAll('.lab-checkbox:checked');
    if (checkedBoxes.length === 0) return;
    
    if (confirm(`Are you sure you want to delete ${checkedBoxes.length} laboratories?`)) {
        const ids = Array.from(checkedBoxes).map(cb => cb.value);
        
        fetch('../api/laboratories.php', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ ids: ids })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error deleting laboratories: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error deleting laboratories');
        });
    }
}

function bulkStatusChange(status) {
    const checkedBoxes = document.querySelectorAll('.lab-checkbox:checked');
    if (checkedBoxes.length === 0) return;
    
    if (confirm(`Are you sure you want to ${status} ${checkedBoxes.length} laboratories?`)) {
        const ids = Array.from(checkedBoxes).map(cb => cb.value);
        
        fetch('../api/laboratories.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ 
                action: 'bulk_status',
                ids: ids,
                status: status
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error updating laboratories: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating laboratories');
        });
    }
}

// Export functionality
function exportLaboratories() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.href = 'manage-labs.php?' + params.toString();
}

// Search functionality with debounce
let searchTimeout;
function debounceSearch() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        document.querySelector('.filters-form').submit();
    }, 500);
}

// Initialize page functionality
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners for form inputs to trigger auto-save
    const formInputs = document.querySelectorAll('#labForm input, #labForm select, #labForm textarea');
    formInputs.forEach(input => {
        input.addEventListener('input', autoSaveDraft);
        input.addEventListener('change', autoSaveDraft);
    });
    
    // Add event listeners for checkboxes
    const labCheckboxes = document.querySelectorAll('.lab-checkbox');
    labCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkActions);
    });
    
    // Add event listener for search input
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('input', debounceSearch);
    }
    
    // Add event listener for image URL input
    const imageUrlInput = document.getElementById('image_url');
    if (imageUrlInput) {
        imageUrlInput.addEventListener('change', function() {
            if (this.value) {
                let preview = document.getElementById('imagePreview');
                if (!preview) {
                    preview = document.createElement('img');
                    preview.id = 'imagePreview';
                    preview.className = 'lab-image-preview';
                    this.parentNode.appendChild(preview);
                }
                preview.src = this.value;
                preview.onerror = function() {
                    this.style.display = 'none';
                };
                preview.onload = function() {
                    this.style.display = 'block';
                };
            }
        });
    }
    
    // Form submission validation
    const labForm = document.getElementById('labForm');
    if (labForm) {
        labForm.addEventListener('submit', function(e) {
            if (!validateLabForm()) {
                e.preventDefault();
                showNotification('Please fill in all required fields', 'error');
            } else {
                clearDraft();
            }
        });
    }
    
    // Load draft if in add mode
    if (document.querySelector('input[name="action"][value="add_lab"]')) {
        setTimeout(loadDraft, 1000);
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl+S to save form
    if (e.ctrlKey && e.key === 's') {
        e.preventDefault();
        const submitBtn = document.querySelector('#labForm button[type="submit"]');
        if (submitBtn) {
            submitBtn.click();
        }
    }
    
    // Escape to close modal
    if (e.key === 'Escape') {
        closeModal();
        closeViewModal();
    }
});

// Add notification styles dynamically
const notificationStyles = `
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 12px 20px;
        border-radius: 4px;
        color: white;
        font-weight: 500;
        z-index: 10000;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .notification.show {
        transform: translateX(0);
    }
    
    .notification-success {
        background: #28a745;
    }
    
    .notification-error {
        background: #dc3545;
    }
    
    .notification-info {
        background: #17a2b8;
    }
    
    .notification i {
        margin-right: 8px;
    }
`;

// Add styles to head
const styleSheet = document.createElement('style');
styleSheet.textContent = notificationStyles;
document.head.appendChild(styleSheet);