<?php
session_start();
require_once '../config/database.php';

// Check authentication
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$database = new Database();
$conn = $database->getConnection();

// Handle form submissions
$message = '';
$messageType = '';

if ($_POST) {
    try {
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'create':
                    $query = "INSERT INTO banners (title, subtitle, description, image_url, button_text, button_url, display_order, is_active) 
                              VALUES (:title, :subtitle, :description, :image_url, :button_text, :button_url, :display_order, :is_active)";
                    $stmt = $conn->prepare($query);
                    
                    $is_active = isset($_POST['is_active']) ? 1 : 0;
                    $display_order = !empty($_POST['display_order']) ? (int)$_POST['display_order'] : 0;
                    
                    $stmt->bindParam(':title', $_POST['title']);
                    $stmt->bindParam(':subtitle', $_POST['subtitle']);
                    $stmt->bindParam(':description', $_POST['description']);
                    $stmt->bindParam(':image_url', $_POST['image_url']);
                    $stmt->bindParam(':button_text', $_POST['button_text']);
                    $stmt->bindParam(':button_url', $_POST['button_url']);
                    $stmt->bindParam(':display_order', $display_order);
                    $stmt->bindParam(':is_active', $is_active);
                    
                    if ($stmt->execute()) {
                        $message = 'Banner created successfully!';
                        $messageType = 'success';
                    }
                    break;
                    
                case 'update':
                    $query = "UPDATE banners SET title = :title, subtitle = :subtitle, description = :description,
                              image_url = :image_url, button_text = :button_text, button_url = :button_url,
                              display_order = :display_order, is_active = :is_active, updated_at = CURRENT_TIMESTAMP
                              WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    
                    $is_active = isset($_POST['is_active']) ? 1 : 0;
                    $display_order = !empty($_POST['display_order']) ? (int)$_POST['display_order'] : 0;
                    
                    $stmt->bindParam(':id', $_POST['id']);
                    $stmt->bindParam(':title', $_POST['title']);
                    $stmt->bindParam(':subtitle', $_POST['subtitle']);
                    $stmt->bindParam(':description', $_POST['description']);
                    $stmt->bindParam(':image_url', $_POST['image_url']);
                    $stmt->bindParam(':button_text', $_POST['button_text']);
                    $stmt->bindParam(':button_url', $_POST['button_url']);
                    $stmt->bindParam(':display_order', $display_order);
                    $stmt->bindParam(':is_active', $is_active);
                    
                    if ($stmt->execute()) {
                        $message = 'Banner updated successfully!';
                        $messageType = 'success';
                    }
                    break;
                    
                case 'delete':
                    $query = "DELETE FROM banners WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':id', $_POST['id']);
                    
                    if ($stmt->execute()) {
                        $message = 'Banner deleted successfully!';
                        $messageType = 'success';
                    }
                    break;
                    
                case 'reorder':
                    // Handle banner reordering
                    $bannerIds = json_decode($_POST['banner_ids'], true);
                    if ($bannerIds) {
                        foreach ($bannerIds as $index => $bannerId) {
                            $updateQuery = "UPDATE banners SET display_order = :order WHERE id = :id";
                            $updateStmt = $conn->prepare($updateQuery);
                            $updateStmt->bindParam(':order', $index);
                            $updateStmt->bindParam(':id', $bannerId);
                            $updateStmt->execute();
                        }
                        $message = 'Banner order updated successfully!';
                        $messageType = 'success';
                    }
                    break;
            }
        }
    } catch(PDOException $e) {
        $message = 'Error: ' . $e->getMessage();
        $messageType = 'error';
    }
}

// Get banners list
$bannersQuery = "SELECT * FROM banners ORDER BY display_order ASC, created_at DESC";
$bannersStmt = $conn->prepare($bannersQuery);
$bannersStmt->execute();
$bannersList = $bannersStmt->fetchAll();

// Get single banner for editing
$editBanner = null;
if (isset($_GET['edit'])) {
    $editQuery = "SELECT * FROM banners WHERE id = :id";
    $editStmt = $conn->prepare($editQuery);
    $editStmt->bindParam(':id', $_GET['edit']);
    $editStmt->execute();
    $editBanner = $editStmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banner Management - TechEng College Admin</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="admin-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
</head>
<body class="admin-body">
    <div class="admin-container">
        <!-- Sidebar -->
        <nav class="admin-sidebar">
            <div class="admin-logo">
                <h2>GPCET Admin</h2>
            </div>
            <ul class="admin-nav">
                <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="banners.php" class="active"><i class="fas fa-images"></i> Banners</a></li>
                <li><a href="ticker.php"><i class="fas fa-bullhorn"></i> News Ticker</a></li>
                <li><a href="news.php"><i class="fas fa-newspaper"></i> News</a></li>
                <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                <li><a href="departments.php"><i class="fas fa-building"></i> Departments</a></li>
                <li><a href="manage-faculty.php"><i class="fas fa-users"></i> Faculty</a></li>
                <li><a href="manage-labs.php"><i class="fas fa-flask"></i> Laboratories</a></li>
                <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="file-manager.php"><i class="fas fa-folder"></i> File Manager</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>Banner Management</h1>
                <button class="btn btn-primary" onclick="showAddForm()">
                    <i class="fas fa-plus"></i> Add Banner
                </button>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <!-- Add/Edit Form -->
            <div id="banner-form" class="admin-section" style="display: <?php echo $editBanner ? 'block' : 'none'; ?>">
                <h2><?php echo $editBanner ? 'Edit Banner' : 'Add Banner'; ?></h2>
                <form method="POST" class="admin-form">
                    <input type="hidden" name="action" value="<?php echo $editBanner ? 'update' : 'create'; ?>">
                    <?php if ($editBanner): ?>
                        <input type="hidden" name="id" value="<?php echo $editBanner['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="title">Title *</label>
                            <input type="text" id="title" name="title" required 
                                   value="<?php echo $editBanner ? htmlspecialchars($editBanner['title']) : ''; ?>"
                                   placeholder="e.g., Welcome to TechEng College">
                        </div>
                        <div class="form-group">
                            <label for="subtitle">Subtitle</label>
                            <input type="text" id="subtitle" name="subtitle" 
                                   value="<?php echo $editBanner ? htmlspecialchars($editBanner['subtitle']) : ''; ?>"
                                   placeholder="e.g., Excellence in Engineering Education">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3" 
                                  placeholder="Brief description of the banner content"><?php echo $editBanner ? htmlspecialchars($editBanner['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="image_url">Background Image URL *</label>
                        <div class="image-upload-container">
                            <input type="url" id="image_url" name="image_url" required
                                   value="<?php echo $editBanner ? htmlspecialchars($editBanner['image_url']) : ''; ?>"
                                   placeholder="https://example.com/banner-image.jpg">
                            <button type="button" class="btn btn-secondary" onclick="showBannerImageUploadModal()">
                                <i class="fas fa-upload"></i> Upload Image
                            </button>
                        </div>
                        <div id="banner-image-preview" class="image-preview">
                            <?php if ($editBanner && $editBanner['image_url']): ?>
                                <img src="<?php echo htmlspecialchars($editBanner['image_url']); ?>" alt="Preview">
                            <?php endif; ?>
                        </div>
                        <small class="form-note">Recommended size: 1920x1080px or 16:9 aspect ratio</small>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="button_text">Button Text</label>
                            <input type="text" id="button_text" name="button_text" 
                                   value="<?php echo $editBanner ? htmlspecialchars($editBanner['button_text']) : ''; ?>"
                                   placeholder="e.g., Learn More, Apply Now">
                        </div>
                        <div class="form-group">
                            <label for="button_url">Button URL</label>
                            <input type="text" id="button_url" name="button_url" 
                                   value="<?php echo $editBanner ? htmlspecialchars($editBanner['button_url']) : ''; ?>"
                                   placeholder="e.g., #about, /admissions">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="display_order">Display Order</label>
                            <input type="number" id="display_order" name="display_order" min="0"
                                   value="<?php echo $editBanner ? $editBanner['display_order'] : '0'; ?>"
                                   placeholder="0">
                            <small class="form-note">Lower numbers appear first</small>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" <?php echo ($editBanner && $editBanner['is_active']) ? 'checked' : 'checked'; ?>>
                                Active (Show on website)
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editBanner ? 'Update Banner' : 'Create Banner'; ?>
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="hideForm()">Cancel</button>
                    </div>
                </form>
            </div>

            <!-- Banners List -->
            <div class="admin-section">
                <div class="section-header">
                    <h2>Homepage Banners (<?php echo count($bannersList); ?>)</h2>
                    <div class="section-actions">
                        <button class="btn btn-secondary" onclick="previewSlider()">
                            <i class="fas fa-eye"></i> Preview Slider
                        </button>
                    </div>
                </div>
                
                <?php if (empty($bannersList)): ?>
                    <p>No banners found. <a href="#" onclick="showAddForm()">Create your first banner</a>.</p>
                <?php else: ?>
                    <div class="banners-list" id="banners-sortable">
                        <?php foreach ($bannersList as $banner): ?>
                        <div class="banner-item" data-id="<?php echo $banner['id']; ?>">
                            <div class="banner-drag-handle">
                                <i class="fas fa-grip-vertical"></i>
                            </div>
                            
                            <div class="banner-preview">
                                <img src="<?php echo htmlspecialchars($banner['image_url']); ?>" alt="<?php echo htmlspecialchars($banner['title']); ?>" loading="lazy">
                                <div class="banner-overlay">
                                    <div class="banner-content-preview">
                                        <h4><?php echo htmlspecialchars($banner['title']); ?></h4>
                                        <?php if ($banner['subtitle']): ?>
                                            <p><?php echo htmlspecialchars($banner['subtitle']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="banner-info">
                                <div class="banner-details">
                                    <h3><?php echo htmlspecialchars($banner['title']); ?></h3>
                                    <?php if ($banner['subtitle']): ?>
                                        <p class="banner-subtitle"><?php echo htmlspecialchars($banner['subtitle']); ?></p>
                                    <?php endif; ?>
                                    <?php if ($banner['description']): ?>
                                        <p class="banner-description"><?php echo htmlspecialchars(Utils::truncateText($banner['description'], 100)); ?></p>
                                    <?php endif; ?>
                                    
                                    <div class="banner-meta">
                                        <span class="banner-order">Order: <?php echo $banner['display_order']; ?></span>
                                        <span class="status-badge status-<?php echo $banner['is_active'] ? 'active' : 'inactive'; ?>">
                                            <?php echo $banner['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                        <?php if ($banner['button_text']): ?>
                                            <span class="banner-button-info">
                                                <i class="fas fa-link"></i> <?php echo htmlspecialchars($banner['button_text']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="banner-actions">
                                    <a href="?edit=<?php echo $banner['id']; ?>" class="btn btn-sm btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <button class="btn btn-sm btn-secondary" onclick="toggleBannerStatus(<?php echo $banner['id']; ?>, <?php echo $banner['is_active'] ? 'false' : 'true'; ?>)">
                                        <i class="fas fa-<?php echo $banner['is_active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                        <?php echo $banner['is_active'] ? 'Hide' : 'Show'; ?>
                                    </button>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this banner?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $banner['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="reorder-note">
                        <i class="fas fa-info-circle"></i>
                        <span>Drag and drop banners to reorder them. Changes are saved automatically.</span>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Banner Image Upload Modal -->
    <div id="banner-image-upload-modal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Upload Banner Image</h3>
                <button class="close-modal" onclick="closeBannerImageUploadModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="upload-area" id="banner-upload-area">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>Drag & drop a banner image here or click to browse</p>
                    <p class="upload-note">Recommended: 1920x1080px, Max 5MB (JPEG, PNG, WebP)</p>
                    <input type="file" id="banner-image-file" accept="image/*" style="display: none;">
                    <button type="button" class="btn btn-primary" onclick="document.getElementById('banner-image-file').click()">
                        Choose File
                    </button>
                </div>
                <div id="banner-upload-progress" class="upload-progress" style="display: none;">
                    <div class="progress-bar">
                        <div class="progress-fill"></div>
                    </div>
                    <p>Uploading...</p>
                </div>
                <div id="banner-upload-result" class="upload-result" style="display: none;">
                    <img id="banner-uploaded-image-preview" src="" alt="Uploaded image">
                    <div class="upload-info">
                        <p><strong>File:</strong> <span id="banner-uploaded-filename"></span></p>
                        <p><strong>Size:</strong> <span id="banner-uploaded-filesize"></span></p>
                        <input type="text" id="banner-uploaded-url" readonly>
                        <button type="button" class="btn btn-primary" onclick="useBannerUploadedImage()">Use This Image</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="admin-script.js"></script>
    <script>
        let sortable;
        
        function showAddForm() {
            document.getElementById('banner-form').style.display = 'block';
            document.getElementById('banner-form').scrollIntoView({ behavior: 'smooth' });
        }
        
        function hideForm() {
            document.getElementById('banner-form').style.display = 'none';
            if (!document.querySelector('input[name="id"]')) {
                document.querySelector('.admin-form').reset();
                document.getElementById('banner-image-preview').innerHTML = '';
            }
        }
        
        function previewSlider() {
            window.open('../index.html', '_blank');
        }
        
        // Banner image upload functions
        function showBannerImageUploadModal() {
            document.getElementById('banner-image-upload-modal').style.display = 'flex';
        }
        
        function closeBannerImageUploadModal() {
            document.getElementById('banner-image-upload-modal').style.display = 'none';
            resetBannerUploadModal();
        }
        
        function resetBannerUploadModal() {
            document.getElementById('banner-upload-area').style.display = 'block';
            document.getElementById('banner-upload-progress').style.display = 'none';
            document.getElementById('banner-upload-result').style.display = 'none';
            document.getElementById('banner-image-file').value = '';
        }
        
        function useBannerUploadedImage() {
            const url = document.getElementById('banner-uploaded-url').value;
            document.getElementById('image_url').value = url;
            updateBannerImagePreview(url);
            closeBannerImageUploadModal();
        }
        
        function updateBannerImagePreview(url) {
            const preview = document.getElementById('banner-image-preview');
            if (url) {
                preview.innerHTML = `<img src="${url}" alt="Preview">`;
            } else {
                preview.innerHTML = '';
            }
        }
        
        function toggleBannerStatus(id, status) {
            const formData = new FormData();
            formData.append('action', 'update');
            formData.append('id', id);
            formData.append('is_active', status ? '1' : '0');
            
            fetch('banners.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(() => {
                location.reload();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to update banner status');
            });
        }
        
        // Initialize sortable functionality
        document.addEventListener('DOMContentLoaded', function() {
            const bannersList = document.getElementById('banners-sortable');
            if (bannersList) {
                sortable = Sortable.create(bannersList, {
                    handle: '.banner-drag-handle',
                    animation: 150,
                    onEnd: function(evt) {
                        const bannerIds = Array.from(bannersList.children).map(item => item.dataset.id);
                        
                        const formData = new FormData();
                        formData.append('action', 'reorder');
                        formData.append('banner_ids', JSON.stringify(bannerIds));
                        
                        fetch('banners.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.text())
                        .then(() => {
                            showAlert('Banner order updated successfully!', 'success');
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showAlert('Failed to update banner order', 'error');
                        });
                    }
                });
            }
            
            // Image preview functionality
            const imageUrlInput = document.getElementById('image_url');
            if (imageUrlInput) {
                imageUrlInput.addEventListener('input', function() {
                    updateBannerImagePreview(this.value);
                });
                
                if (imageUrlInput.value) {
                    updateBannerImagePreview(imageUrlInput.value);
                }
            }
            
            // File upload handling
            const fileInput = document.getElementById('banner-image-file');
            const uploadArea = document.getElementById('banner-upload-area');
            
            if (fileInput && uploadArea) {
                fileInput.addEventListener('change', handleBannerFileUpload);
                
                uploadArea.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    this.classList.add('drag-over');
                });
                
                uploadArea.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    this.classList.remove('drag-over');
                });
                
                uploadArea.addEventListener('drop', function(e) {
                    e.preventDefault();
                    this.classList.remove('drag-over');
                    const files = e.dataTransfer.files;
                    if (files.length > 0) {
                        fileInput.files = files;
                        handleBannerFileUpload();
                    }
                });
            }
        });
        
        function handleBannerFileUpload() {
            const fileInput = document.getElementById('banner-image-file');
            const file = fileInput.files[0];
            
            if (!file) return;
            
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                alert('Please select a valid image file (JPEG, PNG, GIF, WebP)');
                return;
            }
            
            if (file.size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB');
                return;
            }
            
            document.getElementById('banner-upload-area').style.display = 'none';
            document.getElementById('banner-upload-progress').style.display = 'block';
            
            const formData = new FormData();
            formData.append('image', file);
            
            fetch('upload.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('banner-upload-progress').style.display = 'none';
                
                if (data.success) {
                    document.getElementById('banner-upload-result').style.display = 'block';
                    document.getElementById('banner-uploaded-image-preview').src = data.data.url;
                    document.getElementById('banner-uploaded-filename').textContent = data.data.filename;
                    document.getElementById('banner-uploaded-filesize').textContent = formatFileSize(data.data.size);
                    document.getElementById('banner-uploaded-url').value = data.data.url;
                } else {
                    alert('Upload failed: ' + data.message);
                    document.getElementById('banner-upload-area').style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                alert('Upload failed. Please try again.');
                document.getElementById('banner-upload-progress').style.display = 'none';
                document.getElementById('banner-upload-area').style.display = 'block';
            });
        }
        
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        function showAlert(message, type) {
            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;
            alert.textContent = message;
            
            const main = document.querySelector('.admin-main');
            main.insertBefore(alert, main.firstChild);
            
            setTimeout(() => {
                alert.remove();
            }, 3000);
        }
    </script>
</body>
</html>