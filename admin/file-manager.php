<?php
session_start();
require_once '../config/database.php';

// Check authentication
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$uploadDir = '../' . Config::UPLOAD_PATH;
$action = $_GET['action'] ?? 'list';

// Handle different actions
switch ($action) {
    case 'list':
        listFiles();
        break;
    case 'delete':
        deleteFile();
        break;
    case 'rename':
        renameFile();
        break;
    default:
        listFiles();
}

function listFiles() {
    global $uploadDir;
    
    $files = [];
    $totalSize = 0;
    
    if (is_dir($uploadDir)) {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($uploadDir, RecursiveDirectoryIterator::SKIP_DOTS)
        );
        
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $relativePath = str_replace($uploadDir, '', $file->getPathname());
                $relativePath = str_replace('\\', '/', $relativePath);
                
                $fileInfo = [
                    'name' => $file->getFilename(),
                    'path' => $relativePath,
                    'size' => $file->getSize(),
                    'modified' => $file->getMTime(),
                    'url' => Config::getBaseUrl() . '/' . Config::UPLOAD_PATH . $relativePath,
                    'type' => strtolower($file->getExtension())
                ];
                
                $files[] = $fileInfo;
                $totalSize += $file->getSize();
            }
        }
    }
    
    // Sort files by modification time (newest first)
    usort($files, function($a, $b) {
        return $b['modified'] - $a['modified'];
    });
    
    Response::success('Files retrieved successfully', [
        'files' => $files,
        'total_files' => count($files),
        'total_size' => $totalSize
    ]);
}

function deleteFile() {
    global $uploadDir;
    
    $filePath = $_POST['path'] ?? '';
    if (empty($filePath)) {
        Response::error('File path is required');
    }
    
    $fullPath = $uploadDir . $filePath;
    
    // Security check - ensure file is within upload directory
    $realUploadDir = realpath($uploadDir);
    $realFilePath = realpath($fullPath);
    
    if (!$realFilePath || strpos($realFilePath, $realUploadDir) !== 0) {
        Response::error('Invalid file path');
    }
    
    if (file_exists($fullPath) && unlink($fullPath)) {
        Response::success('File deleted successfully');
    } else {
        Response::error('Failed to delete file');
    }
}

function renameFile() {
    global $uploadDir;
    
    $oldPath = $_POST['old_path'] ?? '';
    $newName = $_POST['new_name'] ?? '';
    
    if (empty($oldPath) || empty($newName)) {
        Response::error('Old path and new name are required');
    }
    
    $oldFullPath = $uploadDir . $oldPath;
    $newFullPath = dirname($oldFullPath) . '/' . $newName;
    
    // Security checks
    $realUploadDir = realpath($uploadDir);
    $realOldPath = realpath($oldFullPath);
    
    if (!$realOldPath || strpos($realOldPath, $realUploadDir) !== 0) {
        Response::error('Invalid file path');
    }
    
    // Check if new name is valid
    if (!preg_match('/^[a-zA-Z0-9._-]+$/', $newName)) {
        Response::error('Invalid filename. Use only letters, numbers, dots, hyphens, and underscores.');
    }
    
    if (file_exists($oldFullPath) && rename($oldFullPath, $newFullPath)) {
        Response::success('File renamed successfully');
    } else {
        Response::error('Failed to rename file');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Manager - GPCET Admin</title>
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
                <li><a href="manage-departments.php"><i class="fas fa-building"></i> Departments</a></li>
                <li><a href="manage-faculty.php"><i class="fas fa-users"></i> Faculty</a></li>
                <li><a href="manage-labs.php"><i class="fas fa-flask"></i> Laboratories</a></li>
                <li><a href="news.php"><i class="fas fa-newspaper"></i> News</a></li>
                <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                <li><a href="banners.php"><i class="fas fa-images"></i> Banners</a></li>
                <li><a href="ticker.php"><i class="fas fa-bullhorn"></i> News Ticker</a></li>
                <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="file-manager.php" class="active"><i class="fas fa-folder"></i> Files</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>File Manager</h1>
                <div class="header-actions">
                    <button class="btn btn-primary" onclick="showUploadModal()">
                        <i class="fas fa-upload"></i> Upload Files
                    </button>
                    <button class="btn btn-secondary" onclick="refreshFiles()">
                        <i class="fas fa-sync"></i> Refresh
                    </button>
                </div>
            </div>

            <!-- File Statistics -->
            <div class="file-stats">
                <div class="stat-card">
                    <i class="fas fa-file"></i>
                    <div>
                        <h3 id="total-files">0</h3>
                        <p>Total Files</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-hdd"></i>
                    <div>
                        <h3 id="total-size">0 MB</h3>
                        <p>Total Size</p>
                    </div>
                </div>
            </div>

            <!-- Files Grid -->
            <div class="admin-section">
                <div class="files-header">
                    <h2>Uploaded Files</h2>
                    <div class="view-controls">
                        <button class="view-btn active" data-view="grid" onclick="setView('grid')">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="view-btn" data-view="list" onclick="setView('list')">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
                
                <div id="files-container" class="files-grid">
                    <!-- Files will be loaded here -->
                </div>
                
                <div id="no-files" class="no-files" style="display: none;">
                    <i class="fas fa-folder-open"></i>
                    <p>No files uploaded yet</p>
                    <button class="btn btn-primary" onclick="showUploadModal()">Upload Your First File</button>
                </div>
            </div>
        </main>
    </div>

    <!-- Upload Modal -->
    <div id="upload-modal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Upload Files</h3>
                <button class="close-modal" onclick="closeUploadModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="upload-area" id="upload-area">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>Drag & drop files here or click to browse</p>
                    <p class="upload-note">Supported formats: JPEG, PNG, GIF, WebP (Max 5MB each)</p>
                    <input type="file" id="file-input" accept="image/*" multiple style="display: none;">
                    <button type="button" class="btn btn-primary" onclick="document.getElementById('file-input').click()">
                        Choose Files
                    </button>
                </div>
                <div id="upload-queue" class="upload-queue" style="display: none;">
                    <!-- Upload queue items will appear here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentView = 'grid';
        let files = [];

        // Load files on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadFiles();
            setupUploadHandlers();
        });

        function loadFiles() {
            fetch('file-manager.php?action=list')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        files = data.data.files;
                        updateStats(data.data);
                        renderFiles();
                    } else {
                        console.error('Failed to load files:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error loading files:', error);
                });
        }

        function updateStats(data) {
            document.getElementById('total-files').textContent = data.total_files;
            document.getElementById('total-size').textContent = formatFileSize(data.total_size);
        }

        function renderFiles() {
            const container = document.getElementById('files-container');
            const noFiles = document.getElementById('no-files');

            if (files.length === 0) {
                container.style.display = 'none';
                noFiles.style.display = 'block';
                return;
            }

            container.style.display = currentView === 'grid' ? 'grid' : 'block';
            container.className = `files-${currentView}`;
            noFiles.style.display = 'none';

            container.innerHTML = files.map(file => {
                if (currentView === 'grid') {
                    return createFileCard(file);
                } else {
                    return createFileListItem(file);
                }
            }).join('');
        }

        function createFileCard(file) {
            const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(file.type);
            
            return `
                <div class="file-card">
                    <div class="file-preview">
                        ${isImage ? 
                            `<img src="${file.url}" alt="${file.name}" loading="lazy">` :
                            `<i class="fas fa-file"></i>`
                        }
                    </div>
                    <div class="file-info">
                        <h4 title="${file.name}">${truncateFilename(file.name, 20)}</h4>
                        <p>${formatFileSize(file.size)}</p>
                        <p>${formatDate(file.modified)}</p>
                    </div>
                    <div class="file-actions">
                        <button class="btn btn-sm btn-view" onclick="viewFile('${file.url}')" title="View">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-secondary" onclick="copyUrl('${file.url}')" title="Copy URL">
                            <i class="fas fa-copy"></i>
                        </button>
                        <button class="btn btn-sm btn-delete" onclick="deleteFile('${file.path}')" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        }

        function createFileListItem(file) {
            const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(file.type);
            
            return `
                <div class="file-list-item">
                    <div class="file-icon">
                        ${isImage ? 
                            `<img src="${file.url}" alt="${file.name}">` :
                            `<i class="fas fa-file"></i>`
                        }
                    </div>
                    <div class="file-details">
                        <h4>${file.name}</h4>
                        <p>${formatFileSize(file.size)} • ${formatDate(file.modified)}</p>
                    </div>
                    <div class="file-actions">
                        <button class="btn btn-sm btn-view" onclick="viewFile('${file.url}')">View</button>
                        <button class="btn btn-sm btn-secondary" onclick="copyUrl('${file.url}')">Copy URL</button>
                        <button class="btn btn-sm btn-delete" onclick="deleteFile('${file.path}')">Delete</button>
                    </div>
                </div>
            `;
        }

        function setView(view) {
            currentView = view;
            document.querySelectorAll('.view-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.view === view);
            });
            renderFiles();
        }

        function refreshFiles() {
            loadFiles();
        }

        function viewFile(url) {
            window.open(url, '_blank');
        }

        function copyUrl(url) {
            navigator.clipboard.writeText(url).then(() => {
                alert('URL copied to clipboard!');
            }).catch(() => {
                // Fallback for older browsers
                const textarea = document.createElement('textarea');
                textarea.value = url;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                alert('URL copied to clipboard!');
            });
        }

        function deleteFile(path) {
            if (!confirm('Are you sure you want to delete this file?')) {
                return;
            }

            const formData = new FormData();
            formData.append('path', path);

            fetch('file-manager.php?action=delete', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadFiles(); // Refresh the file list
                } else {
                    alert('Failed to delete file: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error deleting file:', error);
                alert('Error deleting file');
            });
        }

        function showUploadModal() {
            document.getElementById('upload-modal').style.display = 'flex';
        }

        function closeUploadModal() {
            document.getElementById('upload-modal').style.display = 'none';
            document.getElementById('upload-queue').style.display = 'none';
            document.getElementById('upload-area').style.display = 'block';
        }

        function setupUploadHandlers() {
            const fileInput = document.getElementById('file-input');
            const uploadArea = document.getElementById('upload-area');

            fileInput.addEventListener('change', handleFileSelection);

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
                handleFiles(files);
            });
        }

        function handleFileSelection() {
            const files = document.getElementById('file-input').files;
            handleFiles(files);
        }

        function handleFiles(files) {
            if (files.length === 0) return;

            document.getElementById('upload-area').style.display = 'none';
            document.getElementById('upload-queue').style.display = 'block';

            const queue = document.getElementById('upload-queue');
            queue.innerHTML = '';

            Array.from(files).forEach((file, index) => {
                uploadFile(file, index);
            });
        }

        function uploadFile(file, index) {
            const queueItem = document.createElement('div');
            queueItem.className = 'upload-item';
            queueItem.innerHTML = `
                <div class="upload-item-info">
                    <strong>${file.name}</strong>
                    <span>${formatFileSize(file.size)}</span>
                </div>
                <div class="upload-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 0%"></div>
                    </div>
                    <span class="progress-text">0%</span>
                </div>
            `;

            document.getElementById('upload-queue').appendChild(queueItem);

            const formData = new FormData();
            formData.append('image', file);

            const xhr = new XMLHttpRequest();
            
            xhr.upload.addEventListener('progress', function(e) {
                if (e.lengthComputable) {
                    const percentComplete = (e.loaded / e.total) * 100;
                    const progressFill = queueItem.querySelector('.progress-fill');
                    const progressText = queueItem.querySelector('.progress-text');
                    
                    progressFill.style.width = percentComplete + '%';
                    progressText.textContent = Math.round(percentComplete) + '%';
                }
            });

            xhr.addEventListener('load', function() {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        queueItem.classList.add('upload-success');
                        queueItem.querySelector('.progress-text').textContent = 'Complete';
                        setTimeout(() => {
                            loadFiles(); // Refresh file list
                        }, 1000);
                    } else {
                        queueItem.classList.add('upload-error');
                        queueItem.querySelector('.progress-text').textContent = 'Error: ' + response.message;
                    }
                } catch (e) {
                    queueItem.classList.add('upload-error');
                    queueItem.querySelector('.progress-text').textContent = 'Upload failed';
                }
            });

            xhr.addEventListener('error', function() {
                queueItem.classList.add('upload-error');
                queueItem.querySelector('.progress-text').textContent = 'Upload failed';
            });

            xhr.open('POST', 'upload.php');
            xhr.send(formData);
        }

        // Utility functions
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function formatDate(timestamp) {
            return new Date(timestamp * 1000).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function truncateFilename(filename, maxLength) {
            if (filename.length <= maxLength) return filename;
            const ext = filename.split('.').pop();
            const name = filename.substring(0, filename.lastIndexOf('.'));
            const truncated = name.substring(0, maxLength - ext.length - 4) + '...';
            return truncated + '.' + ext;
        }
    </script>
</body>
</html>