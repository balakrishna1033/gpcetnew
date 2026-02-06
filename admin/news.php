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
                    $query = "INSERT INTO news (title, content, excerpt, category, author, image_url, published_date, status, featured) 
                              VALUES (:title, :content, :excerpt, :category, :author, :image_url, :published_date, :status, :featured)";
                    $stmt = $conn->prepare($query);
                    
                    $excerpt = !empty($_POST['excerpt']) ? $_POST['excerpt'] : Utils::truncateText($_POST['content']);
                    $featured = isset($_POST['featured']) ? 1 : 0;
                    
                    $stmt->bindParam(':title', $_POST['title']);
                    $stmt->bindParam(':content', $_POST['content']);
                    $stmt->bindParam(':excerpt', $excerpt);
                    $stmt->bindParam(':category', $_POST['category']);
                    $stmt->bindParam(':author', $_POST['author']);
                    $stmt->bindParam(':image_url', $_POST['image_url']);
                    $stmt->bindParam(':published_date', $_POST['published_date']);
                    $stmt->bindParam(':status', $_POST['status']);
                    $stmt->bindParam(':featured', $featured);
                    
                    if ($stmt->execute()) {
                        $message = 'News article created successfully!';
                        $messageType = 'success';
                    }
                    break;
                    
                case 'update':
                    $query = "UPDATE news SET title = :title, content = :content, excerpt = :excerpt, 
                              category = :category, author = :author, image_url = :image_url, 
                              published_date = :published_date, status = :status, featured = :featured,
                              updated_at = CURRENT_TIMESTAMP WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    
                    $excerpt = !empty($_POST['excerpt']) ? $_POST['excerpt'] : Utils::truncateText($_POST['content']);
                    $featured = isset($_POST['featured']) ? 1 : 0;
                    
                    $stmt->bindParam(':id', $_POST['id']);
                    $stmt->bindParam(':title', $_POST['title']);
                    $stmt->bindParam(':content', $_POST['content']);
                    $stmt->bindParam(':excerpt', $excerpt);
                    $stmt->bindParam(':category', $_POST['category']);
                    $stmt->bindParam(':author', $_POST['author']);
                    $stmt->bindParam(':image_url', $_POST['image_url']);
                    $stmt->bindParam(':published_date', $_POST['published_date']);
                    $stmt->bindParam(':status', $_POST['status']);
                    $stmt->bindParam(':featured', $featured);
                    
                    if ($stmt->execute()) {
                        $message = 'News article updated successfully!';
                        $messageType = 'success';
                    }
                    break;
                    
                case 'delete':
                    $query = "UPDATE news SET status = 'archived' WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':id', $_POST['id']);
                    
                    if ($stmt->execute()) {
                        $message = 'News article deleted successfully!';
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

// Get news list
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$countQuery = "SELECT COUNT(*) as total FROM news WHERE status != 'archived'";
$countStmt = $conn->prepare($countQuery);
$countStmt->execute();
$totalNews = $countStmt->fetch()['total'];
$totalPages = ceil($totalNews / $limit);

$newsQuery = "SELECT id, title, category, author, published_date, status, featured, views, created_at 
              FROM news WHERE status != 'archived' 
              ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$newsStmt = $conn->prepare($newsQuery);
$newsStmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$newsStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$newsStmt->execute();
$newsList = $newsStmt->fetchAll();

// Get single news for editing
$editNews = null;
if (isset($_GET['edit'])) {
    $editQuery = "SELECT * FROM news WHERE id = :id";
    $editStmt = $conn->prepare($editQuery);
    $editStmt->bindParam(':id', $_GET['edit']);
    $editStmt->execute();
    $editNews = $editStmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News Management - TechEng College Admin</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="admin-styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
                <li><a href="banners.php"><i class="fas fa-images"></i> Banners</a></li>
                <li><a href="ticker.php"><i class="fas fa-bullhorn"></i> News Ticker</a></li>
                <li><a href="news.php" class="active"><i class="fas fa-newspaper"></i> News</a></li>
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
                <h1>News Management</h1>
                <button class="btn btn-primary" onclick="showAddForm()">
                    <i class="fas fa-plus"></i> Add News
                </button>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <!-- Add/Edit Form -->
            <div id="news-form" class="admin-section" style="display: <?php echo $editNews ? 'block' : 'none'; ?>">
                <h2><?php echo $editNews ? 'Edit News' : 'Add News'; ?></h2>
                <form method="POST" class="admin-form">
                    <input type="hidden" name="action" value="<?php echo $editNews ? 'update' : 'create'; ?>">
                    <?php if ($editNews): ?>
                        <input type="hidden" name="id" value="<?php echo $editNews['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="title">Title *</label>
                            <input type="text" id="title" name="title" required 
                                   value="<?php echo $editNews ? htmlspecialchars($editNews['title']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="research" <?php echo ($editNews && $editNews['category'] == 'research') ? 'selected' : ''; ?>>Research</option>
                                <option value="achievement" <?php echo ($editNews && $editNews['category'] == 'achievement') ? 'selected' : ''; ?>>Achievement</option>
                                <option value="partnership" <?php echo ($editNews && $editNews['category'] == 'partnership') ? 'selected' : ''; ?>>Partnership</option>
                                <option value="sustainability" <?php echo ($editNews && $editNews['category'] == 'sustainability') ? 'selected' : ''; ?>>Sustainability</option>
                                <option value="international" <?php echo ($editNews && $editNews['category'] == 'international') ? 'selected' : ''; ?>>International</option>
                                <option value="innovation" <?php echo ($editNews && $editNews['category'] == 'innovation') ? 'selected' : ''; ?>>Innovation</option>
                                <option value="general" <?php echo ($editNews && $editNews['category'] == 'general') ? 'selected' : ''; ?>>General</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="excerpt">Excerpt</label>
                        <textarea id="excerpt" name="excerpt" rows="3" placeholder="Brief summary (auto-generated if empty)"><?php echo $editNews ? htmlspecialchars($editNews['excerpt']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Content *</label>
                        <div class="editor-toolbar">
                            <button type="button" class="editor-btn" onclick="formatText('bold')"><i class="fas fa-bold"></i></button>
                            <button type="button" class="editor-btn" onclick="formatText('italic')"><i class="fas fa-italic"></i></button>
                            <button type="button" class="editor-btn" onclick="formatText('underline')"><i class="fas fa-underline"></i></button>
                            <button type="button" class="editor-btn" onclick="formatText('insertUnorderedList')"><i class="fas fa-list-ul"></i></button>
                            <button type="button" class="editor-btn" onclick="formatText('insertOrderedList')"><i class="fas fa-list-ol"></i></button>
                            <button type="button" class="editor-btn" onclick="insertLink()"><i class="fas fa-link"></i></button>
                            <button type="button" class="editor-btn" onclick="showImageUpload()"><i class="fas fa-image"></i></button>
                        </div>
                        <div id="content-editor" class="rich-editor" contenteditable="true"><?php echo $editNews ? htmlspecialchars($editNews['content']) : ''; ?></div>
                        <textarea id="content" name="content" style="display: none;" required><?php echo $editNews ? htmlspecialchars($editNews['content']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="author">Author *</label>
                            <input type="text" id="author" name="author" required 
                                   value="<?php echo $editNews ? htmlspecialchars($editNews['author']) : $_SESSION['admin_name']; ?>">
                        </div>
                        <div class="form-group">
                            <label for="published_date">Published Date *</label>
                            <input type="date" id="published_date" name="published_date" required 
                                   value="<?php echo $editNews ? $editNews['published_date'] : date('Y-m-d'); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="image_url">Image URL</label>
                        <div class="image-upload-container">
                            <input type="url" id="image_url" name="image_url" 
                                   value="<?php echo $editNews ? htmlspecialchars($editNews['image_url']) : ''; ?>"
                                   placeholder="https://example.com/image.jpg">
                            <button type="button" class="btn btn-secondary" onclick="showImageUploadModal()">
                                <i class="fas fa-upload"></i> Upload Image
                            </button>
                        </div>
                        <div id="image-preview" class="image-preview">
                            <?php if ($editNews && $editNews['image_url']): ?>
                                <img src="<?php echo htmlspecialchars($editNews['image_url']); ?>" alt="Preview">
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="draft" <?php echo ($editNews && $editNews['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?php echo ($editNews && $editNews['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="featured" <?php echo ($editNews && $editNews['featured']) ? 'checked' : ''; ?>>
                                Featured Article
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editNews ? 'Update News' : 'Create News'; ?>
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="hideForm()">Cancel</button>
                    </div>
                </form>
            </div>

            <!-- News List -->
            <div class="admin-section">
                <h2>News Articles (<?php echo $totalNews; ?>)</h2>
                
                <?php if (empty($newsList)): ?>
                    <p>No news articles found. <a href="#" onclick="showAddForm()">Create your first article</a>.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Author</th>
                                    <th>Published</th>
                                    <th>Status</th>
                                    <th>Views</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($newsList as $news): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($news['title']); ?></strong>
                                        <?php if ($news['featured']): ?>
                                            <span class="featured-badge"><i class="fas fa-star"></i></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="category-badge category-<?php echo $news['category']; ?>"><?php echo ucfirst($news['category']); ?></span></td>
                                    <td><?php echo htmlspecialchars($news['author']); ?></td>
                                    <td><?php echo Utils::formatDate($news['published_date']); ?></td>
                                    <td><span class="status-badge status-<?php echo $news['status']; ?>"><?php echo ucfirst($news['status']); ?></span></td>
                                    <td><?php echo $news['views']; ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="?edit=<?php echo $news['id']; ?>" class="btn btn-sm btn-edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this news article?')">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $news['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a href="?page=<?php echo $i; ?>" class="<?php echo $i == $page ? 'active' : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Image Upload Modal -->
    <div id="image-upload-modal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Upload Image</h3>
                <button class="close-modal" onclick="closeImageUploadModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="upload-area" id="upload-area">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>Drag & drop an image here or click to browse</p>
                    <input type="file" id="image-file" accept="image/*" style="display: none;">
                    <button type="button" class="btn btn-primary" onclick="document.getElementById('image-file').click()">
                        Choose File
                    </button>
                </div>
                <div id="upload-progress" class="upload-progress" style="display: none;">
                    <div class="progress-bar">
                        <div class="progress-fill"></div>
                    </div>
                    <p>Uploading...</p>
                </div>
                <div id="upload-result" class="upload-result" style="display: none;">
                    <img id="uploaded-image-preview" src="" alt="Uploaded image">
                    <div class="upload-info">
                        <p><strong>File:</strong> <span id="uploaded-filename"></span></p>
                        <p><strong>Size:</strong> <span id="uploaded-filesize"></span></p>
                        <input type="text" id="uploaded-url" readonly>
                        <button type="button" class="btn btn-primary" onclick="useUploadedImage()">Use This Image</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showAddForm() {
            document.getElementById('news-form').style.display = 'block';
            document.getElementById('news-form').scrollIntoView({ behavior: 'smooth' });
        }
        
        function hideForm() {
            document.getElementById('news-form').style.display = 'none';
            // Clear form if it's add form
            if (!document.querySelector('input[name="id"]')) {
                document.querySelector('.admin-form').reset();
                document.getElementById('content-editor').innerHTML = '';
            }
        }
        
        // Rich Text Editor Functions
        function formatText(command, value = null) {
            document.execCommand(command, false, value);
            document.getElementById('content-editor').focus();
            updateHiddenTextarea();
        }
        
        function insertLink() {
            const url = prompt('Enter URL:');
            if (url) {
                formatText('createLink', url);
            }
        }
        
        function showImageUpload() {
            showImageUploadModal();
        }
        
        function updateHiddenTextarea() {
            const editor = document.getElementById('content-editor');
            const textarea = document.getElementById('content');
            textarea.value = editor.innerHTML;
        }
        
        // Image Upload Functions
        function showImageUploadModal() {
            document.getElementById('image-upload-modal').style.display = 'flex';
        }
        
        function closeImageUploadModal() {
            document.getElementById('image-upload-modal').style.display = 'none';
            resetUploadModal();
        }
        
        function resetUploadModal() {
            document.getElementById('upload-area').style.display = 'block';
            document.getElementById('upload-progress').style.display = 'none';
            document.getElementById('upload-result').style.display = 'none';
            document.getElementById('image-file').value = '';
        }
        
        function useUploadedImage() {
            const url = document.getElementById('uploaded-url').value;
            document.getElementById('image_url').value = url;
            updateImagePreview(url);
            closeImageUploadModal();
        }
        
        function updateImagePreview(url) {
            const preview = document.getElementById('image-preview');
            if (url) {
                preview.innerHTML = `<img src="${url}" alt="Preview">`;
            } else {
                preview.innerHTML = '';
            }
        }
        
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        // Initialize editor and upload functionality
        document.addEventListener('DOMContentLoaded', function() {
            const editor = document.getElementById('content-editor');
            const textarea = document.getElementById('content');
            const imageUrlInput = document.getElementById('image_url');
            const fileInput = document.getElementById('image-file');
            const uploadArea = document.getElementById('upload-area');
            
            // Update hidden textarea when editor content changes
            editor.addEventListener('input', updateHiddenTextarea);
            editor.addEventListener('paste', function(e) {
                setTimeout(updateHiddenTextarea, 10);
            });
            
            // Update image preview when URL changes
            imageUrlInput.addEventListener('input', function() {
                updateImagePreview(this.value);
            });
            
            // Initialize image preview if editing
            if (imageUrlInput.value) {
                updateImagePreview(imageUrlInput.value);
            }
            
            // File upload handling
            fileInput.addEventListener('change', handleFileUpload);
            
            // Drag and drop handling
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
                    handleFileUpload();
                }
            });
            
            // Form submission handler
            document.querySelector('.admin-form').addEventListener('submit', function(e) {
                updateHiddenTextarea();
            });
        });
        
        function handleFileUpload() {
            const fileInput = document.getElementById('image-file');
            const file = fileInput.files[0];
            
            if (!file) return;
            
            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                alert('Please select a valid image file (JPEG, PNG, GIF, WebP)');
                return;
            }
            
            // Validate file size (5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB');
                return;
            }
            
            // Show progress
            document.getElementById('upload-area').style.display = 'none';
            document.getElementById('upload-progress').style.display = 'block';
            
            // Create FormData
            const formData = new FormData();
            formData.append('image', file);
            
            // Upload file
            fetch('upload.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('upload-progress').style.display = 'none';
                
                if (data.success) {
                    // Show result
                    document.getElementById('upload-result').style.display = 'block';
                    document.getElementById('uploaded-image-preview').src = data.data.url;
                    document.getElementById('uploaded-filename').textContent = data.data.filename;
                    document.getElementById('uploaded-filesize').textContent = formatFileSize(data.data.size);
                    document.getElementById('uploaded-url').value = data.data.url;
                } else {
                    alert('Upload failed: ' + data.message);
                    document.getElementById('upload-area').style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                alert('Upload failed. Please try again.');
                document.getElementById('upload-progress').style.display = 'none';
                document.getElementById('upload-area').style.display = 'block';
            });
        }
    </script>
</body>
</html>