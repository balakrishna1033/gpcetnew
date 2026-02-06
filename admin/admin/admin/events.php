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
                    $query = "INSERT INTO events (title, description, category, start_date, end_date, start_time, end_time, 
                              location, image_url, registration_open, registration_deadline, max_participants, 
                              contact_email, contact_phone, featured) 
                              VALUES (:title, :description, :category, :start_date, :end_date, :start_time, :end_time,
                              :location, :image_url, :registration_open, :registration_deadline, :max_participants,
                              :contact_email, :contact_phone, :featured)";
                    $stmt = $conn->prepare($query);
                    
                    $featured = isset($_POST['featured']) ? 1 : 0;
                    $registration_open = isset($_POST['registration_open']) ? 1 : 0;
                    $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : null;
                    $start_time = !empty($_POST['start_time']) ? $_POST['start_time'] : null;
                    $end_time = !empty($_POST['end_time']) ? $_POST['end_time'] : null;
                    $registration_deadline = !empty($_POST['registration_deadline']) ? $_POST['registration_deadline'] : null;
                    $max_participants = !empty($_POST['max_participants']) ? (int)$_POST['max_participants'] : null;
                    
                    $stmt->bindParam(':title', $_POST['title']);
                    $stmt->bindParam(':description', $_POST['description']);
                    $stmt->bindParam(':category', $_POST['category']);
                    $stmt->bindParam(':start_date', $_POST['start_date']);
                    $stmt->bindParam(':end_date', $end_date);
                    $stmt->bindParam(':start_time', $start_time);
                    $stmt->bindParam(':end_time', $end_time);
                    $stmt->bindParam(':location', $_POST['location']);
                    $stmt->bindParam(':image_url', $_POST['image_url']);
                    $stmt->bindParam(':registration_open', $registration_open);
                    $stmt->bindParam(':registration_deadline', $registration_deadline);
                    $stmt->bindParam(':max_participants', $max_participants);
                    $stmt->bindParam(':contact_email', $_POST['contact_email']);
                    $stmt->bindParam(':contact_phone', $_POST['contact_phone']);
                    $stmt->bindParam(':featured', $featured);
                    
                    if ($stmt->execute()) {
                        $message = 'Event created successfully!';
                        $messageType = 'success';
                    }
                    break;
                    
                case 'update':
                    $query = "UPDATE events SET title = :title, description = :description, category = :category,
                              start_date = :start_date, end_date = :end_date, start_time = :start_time, end_time = :end_time,
                              location = :location, image_url = :image_url, registration_open = :registration_open,
                              registration_deadline = :registration_deadline, max_participants = :max_participants,
                              contact_email = :contact_email, contact_phone = :contact_phone, featured = :featured,
                              updated_at = CURRENT_TIMESTAMP WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    
                    $featured = isset($_POST['featured']) ? 1 : 0;
                    $registration_open = isset($_POST['registration_open']) ? 1 : 0;
                    $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : null;
                    $start_time = !empty($_POST['start_time']) ? $_POST['start_time'] : null;
                    $end_time = !empty($_POST['end_time']) ? $_POST['end_time'] : null;
                    $registration_deadline = !empty($_POST['registration_deadline']) ? $_POST['registration_deadline'] : null;
                    $max_participants = !empty($_POST['max_participants']) ? (int)$_POST['max_participants'] : null;
                    
                    $stmt->bindParam(':id', $_POST['id']);
                    $stmt->bindParam(':title', $_POST['title']);
                    $stmt->bindParam(':description', $_POST['description']);
                    $stmt->bindParam(':category', $_POST['category']);
                    $stmt->bindParam(':start_date', $_POST['start_date']);
                    $stmt->bindParam(':end_date', $end_date);
                    $stmt->bindParam(':start_time', $start_time);
                    $stmt->bindParam(':end_time', $end_time);
                    $stmt->bindParam(':location', $_POST['location']);
                    $stmt->bindParam(':image_url', $_POST['image_url']);
                    $stmt->bindParam(':registration_open', $registration_open);
                    $stmt->bindParam(':registration_deadline', $registration_deadline);
                    $stmt->bindParam(':max_participants', $max_participants);
                    $stmt->bindParam(':contact_email', $_POST['contact_email']);
                    $stmt->bindParam(':contact_phone', $_POST['contact_phone']);
                    $stmt->bindParam(':featured', $featured);
                    
                    if ($stmt->execute()) {
                        $message = 'Event updated successfully!';
                        $messageType = 'success';
                    }
                    break;
                    
                case 'delete':
                    $query = "UPDATE events SET status = 'cancelled' WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':id', $_POST['id']);
                    
                    if ($stmt->execute()) {
                        $message = 'Event cancelled successfully!';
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

// Get events list
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$countQuery = "SELECT COUNT(*) as total FROM events WHERE status != 'cancelled'";
$countStmt = $conn->prepare($countQuery);
$countStmt->execute();
$totalEvents = $countStmt->fetch()['total'];
$totalPages = ceil($totalEvents / $limit);

$eventsQuery = "SELECT e.*, COUNT(er.id) as registration_count 
                FROM events e 
                LEFT JOIN event_registrations er ON e.id = er.event_id AND er.status = 'registered'
                WHERE e.status != 'cancelled' 
                GROUP BY e.id
                ORDER BY e.start_date DESC 
                LIMIT :limit OFFSET :offset";
$eventsStmt = $conn->prepare($eventsQuery);
$eventsStmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$eventsStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$eventsStmt->execute();
$eventsList = $eventsStmt->fetchAll();

// Get single event for editing
$editEvent = null;
if (isset($_GET['edit'])) {
    $editQuery = "SELECT * FROM events WHERE id = :id";
    $editStmt = $conn->prepare($editQuery);
    $editStmt->bindParam(':id', $_GET['edit']);
    $editStmt->execute();
    $editEvent = $editStmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events Management - TechEng College Admin</title>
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
                <li><a href="news.php"><i class="fas fa-newspaper"></i> News</a></li>
                <li><a href="events.php" class="active"><i class="fas fa-calendar"></i> Events</a></li>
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
                <h1>Events Management</h1>
                <button class="btn btn-primary" onclick="showAddForm()">
                    <i class="fas fa-plus"></i> Add Event
                </button>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <!-- Add/Edit Form -->
            <div id="event-form" class="admin-section" style="display: <?php echo $editEvent ? 'block' : 'none'; ?>">
                <h2><?php echo $editEvent ? 'Edit Event' : 'Add Event'; ?></h2>
                <form method="POST" class="admin-form">
                    <input type="hidden" name="action" value="<?php echo $editEvent ? 'update' : 'create'; ?>">
                    <?php if ($editEvent): ?>
                        <input type="hidden" name="id" value="<?php echo $editEvent['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="title">Event Title *</label>
                            <input type="text" id="title" name="title" required 
                                   value="<?php echo $editEvent ? htmlspecialchars($editEvent['title']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="category">Category *</label>
                            <select id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="festival" <?php echo ($editEvent && $editEvent['category'] == 'festival') ? 'selected' : ''; ?>>Festival</option>
                                <option value="lecture" <?php echo ($editEvent && $editEvent['category'] == 'lecture') ? 'selected' : ''; ?>>Lecture</option>
                                <option value="competition" <?php echo ($editEvent && $editEvent['category'] == 'competition') ? 'selected' : ''; ?>>Competition</option>
                                <option value="career" <?php echo ($editEvent && $editEvent['category'] == 'career') ? 'selected' : ''; ?>>Career</option>
                                <option value="research" <?php echo ($editEvent && $editEvent['category'] == 'research') ? 'selected' : ''; ?>>Research</option>
                                <option value="workshop" <?php echo ($editEvent && $editEvent['category'] == 'workshop') ? 'selected' : ''; ?>>Workshop</option>
                                <option value="seminar" <?php echo ($editEvent && $editEvent['category'] == 'seminar') ? 'selected' : ''; ?>>Seminar</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <div class="editor-toolbar">
                            <button type="button" class="editor-btn" onclick="formatEventText('bold')"><i class="fas fa-bold"></i></button>
                            <button type="button" class="editor-btn" onclick="formatEventText('italic')"><i class="fas fa-italic"></i></button>
                            <button type="button" class="editor-btn" onclick="formatEventText('underline')"><i class="fas fa-underline"></i></button>
                            <button type="button" class="editor-btn" onclick="formatEventText('insertUnorderedList')"><i class="fas fa-list-ul"></i></button>
                            <button type="button" class="editor-btn" onclick="formatEventText('insertOrderedList')"><i class="fas fa-list-ol"></i></button>
                            <button type="button" class="editor-btn" onclick="insertEventLink()"><i class="fas fa-link"></i></button>
                            <button type="button" class="editor-btn" onclick="showEventImageUpload()"><i class="fas fa-image"></i></button>
                        </div>
                        <div id="description-editor" class="rich-editor" contenteditable="true"><?php echo $editEvent ? htmlspecialchars($editEvent['description']) : ''; ?></div>
                        <textarea id="description" name="description" style="display: none;" required><?php echo $editEvent ? htmlspecialchars($editEvent['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="start_date">Start Date *</label>
                            <input type="date" id="start_date" name="start_date" required 
                                   value="<?php echo $editEvent ? $editEvent['start_date'] : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" id="end_date" name="end_date" 
                                   value="<?php echo $editEvent ? $editEvent['end_date'] : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="start_time">Start Time</label>
                            <input type="time" id="start_time" name="start_time" 
                                   value="<?php echo $editEvent ? $editEvent['start_time'] : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="end_time">End Time</label>
                            <input type="time" id="end_time" name="end_time" 
                                   value="<?php echo $editEvent ? $editEvent['end_time'] : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Location *</label>
                        <input type="text" id="location" name="location" required 
                               value="<?php echo $editEvent ? htmlspecialchars($editEvent['location']) : ''; ?>"
                               placeholder="e.g., Main Auditorium, Computer Lab, Sports Complex">
                    </div>
                    
                    <div class="form-group">
                        <label for="image_url">Image URL</label>
                        <div class="image-upload-container">
                            <input type="url" id="image_url" name="image_url" 
                                   value="<?php echo $editEvent ? htmlspecialchars($editEvent['image_url']) : ''; ?>"
                                   placeholder="https://example.com/event-image.jpg">
                            <button type="button" class="btn btn-secondary" onclick="showEventImageUploadModal()">
                                <i class="fas fa-upload"></i> Upload Image
                            </button>
                        </div>
                        <div id="event-image-preview" class="image-preview">
                            <?php if ($editEvent && $editEvent['image_url']): ?>
                                <img src="<?php echo htmlspecialchars($editEvent['image_url']); ?>" alt="Preview">
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="max_participants">Max Participants</label>
                            <input type="number" id="max_participants" name="max_participants" min="1"
                                   value="<?php echo $editEvent ? $editEvent['max_participants'] : ''; ?>"
                                   placeholder="Leave empty for unlimited">
                        </div>
                        <div class="form-group">
                            <label for="registration_deadline">Registration Deadline</label>
                            <input type="date" id="registration_deadline" name="registration_deadline" 
                                   value="<?php echo $editEvent ? $editEvent['registration_deadline'] : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_email">Contact Email</label>
                            <input type="email" id="contact_email" name="contact_email" 
                                   value="<?php echo $editEvent ? htmlspecialchars($editEvent['contact_email']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="contact_phone">Contact Phone</label>
                            <input type="tel" id="contact_phone" name="contact_phone" 
                                   value="<?php echo $editEvent ? htmlspecialchars($editEvent['contact_phone']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="registration_open" <?php echo ($editEvent && $editEvent['registration_open']) ? 'checked' : 'checked'; ?>>
                                Registration Open
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="featured" <?php echo ($editEvent && $editEvent['featured']) ? 'checked' : ''; ?>>
                                Featured Event
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editEvent ? 'Update Event' : 'Create Event'; ?>
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="hideForm()">Cancel</button>
                    </div>
                </form>
            </div>

            <!-- Events List -->
            <div class="admin-section">
                <h2>Events (<?php echo $totalEvents; ?>)</h2>
                
                <?php if (empty($eventsList)): ?>
                    <p>No events found. <a href="#" onclick="showAddForm()">Create your first event</a>.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Category</th>
                                    <th>Date</th>
                                    <th>Location</th>
                                    <th>Registrations</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($eventsList as $event): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($event['title']); ?></strong>
                                        <?php if ($event['featured']): ?>
                                            <span class="featured-badge"><i class="fas fa-star"></i></span>
                                        <?php endif; ?>
                                        <?php if (!$event['registration_open']): ?>
                                            <span class="closed-badge">Registration Closed</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="category-badge category-<?php echo $event['category']; ?>"><?php echo ucfirst($event['category']); ?></span></td>
                                    <td>
                                        <?php echo Utils::formatDate($event['start_date']); ?>
                                        <?php if ($event['end_date'] && $event['end_date'] != $event['start_date']): ?>
                                            <br><small>to <?php echo Utils::formatDate($event['end_date']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($event['location']); ?></td>
                                    <td>
                                        <?php echo $event['registration_count']; ?>
                                        <?php if ($event['max_participants']): ?>
                                            / <?php echo $event['max_participants']; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $status = $event['status'];
                                        if (strtotime($event['start_date']) > time()) {
                                            $status = 'upcoming';
                                        } elseif (strtotime($event['start_date']) <= time() && (!$event['end_date'] || strtotime($event['end_date']) >= time())) {
                                            $status = 'ongoing';
                                        } elseif ($event['end_date'] && strtotime($event['end_date']) < time()) {
                                            $status = 'completed';
                                        }
                                        ?>
                                        <span class="status-badge status-<?php echo $status; ?>"><?php echo ucfirst($status); ?></span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="?edit=<?php echo $event['id']; ?>" class="btn btn-sm btn-edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="event-registrations.php?event_id=<?php echo $event['id']; ?>" class="btn btn-sm btn-view">
                                                <i class="fas fa-users"></i>
                                            </a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to cancel this event?')">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-delete">
                                                    <i class="fas fa-ban"></i>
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
    <div id="event-image-upload-modal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Upload Event Image</h3>
                <button class="close-modal" onclick="closeEventImageUploadModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="upload-area" id="event-upload-area">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>Drag & drop an image here or click to browse</p>
                    <input type="file" id="event-image-file" accept="image/*" style="display: none;">
                    <button type="button" class="btn btn-primary" onclick="document.getElementById('event-image-file').click()">
                        Choose File
                    </button>
                </div>
                <div id="event-upload-progress" class="upload-progress" style="display: none;">
                    <div class="progress-bar">
                        <div class="progress-fill"></div>
                    </div>
                    <p>Uploading...</p>
                </div>
                <div id="event-upload-result" class="upload-result" style="display: none;">
                    <img id="event-uploaded-image-preview" src="" alt="Uploaded image">
                    <div class="upload-info">
                        <p><strong>File:</strong> <span id="event-uploaded-filename"></span></p>
                        <p><strong>Size:</strong> <span id="event-uploaded-filesize"></span></p>
                        <input type="text" id="event-uploaded-url" readonly>
                        <button type="button" class="btn btn-primary" onclick="useEventUploadedImage()">Use This Image</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showAddForm() {
            document.getElementById('event-form').style.display = 'block';
            document.getElementById('event-form').scrollIntoView({ behavior: 'smooth' });
        }
        
        function hideForm() {
            document.getElementById('event-form').style.display = 'none';
            // Clear form if it's add form
            if (!document.querySelector('input[name="id"]')) {
                document.querySelector('.admin-form').reset();
                document.getElementById('description-editor').innerHTML = '';
            }
        }
        
        // Rich Text Editor Functions for Events
        function formatEventText(command, value = null) {
            document.execCommand(command, false, value);
            document.getElementById('description-editor').focus();
            updateEventHiddenTextarea();
        }
        
        function insertEventLink() {
            const url = prompt('Enter URL:');
            if (url) {
                formatEventText('createLink', url);
            }
        }
        
        function showEventImageUpload() {
            showEventImageUploadModal();
        }
        
        function updateEventHiddenTextarea() {
            const editor = document.getElementById('description-editor');
            const textarea = document.getElementById('description');
            textarea.value = editor.innerHTML;
        }
        
        // Event Image Upload Functions
        function showEventImageUploadModal() {
            document.getElementById('event-image-upload-modal').style.display = 'flex';
        }
        
        function closeEventImageUploadModal() {
            document.getElementById('event-image-upload-modal').style.display = 'none';
            resetEventUploadModal();
        }
        
        function resetEventUploadModal() {
            document.getElementById('event-upload-area').style.display = 'block';
            document.getElementById('event-upload-progress').style.display = 'none';
            document.getElementById('event-upload-result').style.display = 'none';
            document.getElementById('event-image-file').value = '';
        }
        
        function useEventUploadedImage() {
            const url = document.getElementById('event-uploaded-url').value;
            document.getElementById('image_url').value = url;
            updateEventImagePreview(url);
            closeEventImageUploadModal();
        }
        
        function updateEventImagePreview(url) {
            const preview = document.getElementById('event-image-preview');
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
            const editor = document.getElementById('description-editor');
            const textarea = document.getElementById('description');
            const imageUrlInput = document.getElementById('image_url');
            const fileInput = document.getElementById('event-image-file');
            const uploadArea = document.getElementById('event-upload-area');
            
            // Update hidden textarea when editor content changes
            editor.addEventListener('input', updateEventHiddenTextarea);
            editor.addEventListener('paste', function(e) {
                setTimeout(updateEventHiddenTextarea, 10);
            });
            
            // Update image preview when URL changes
            imageUrlInput.addEventListener('input', function() {
                updateEventImagePreview(this.value);
            });
            
            // Initialize image preview if editing
            if (imageUrlInput.value) {
                updateEventImagePreview(imageUrlInput.value);
            }
            
            // File upload handling
            fileInput.addEventListener('change', handleEventFileUpload);
            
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
                    handleEventFileUpload();
                }
            });
            
            // Set minimum date to today for new events
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const registrationDeadlineInput = document.getElementById('registration_deadline');
            
            if (!startDateInput.value) {
                startDateInput.min = new Date().toISOString().split('T')[0];
            }
            
            startDateInput.addEventListener('change', function() {
                endDateInput.min = this.value;
                registrationDeadlineInput.max = this.value;
            });
            
            // Form submission handler
            document.querySelector('.admin-form').addEventListener('submit', function(e) {
                updateEventHiddenTextarea();
            });
        });
        
        function handleEventFileUpload() {
            const fileInput = document.getElementById('event-image-file');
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
            document.getElementById('event-upload-area').style.display = 'none';
            document.getElementById('event-upload-progress').style.display = 'block';
            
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
                document.getElementById('event-upload-progress').style.display = 'none';
                
                if (data.success) {
                    // Show result
                    document.getElementById('event-upload-result').style.display = 'block';
                    document.getElementById('event-uploaded-image-preview').src = data.data.url;
                    document.getElementById('event-uploaded-filename').textContent = data.data.filename;
                    document.getElementById('event-uploaded-filesize').textContent = formatFileSize(data.data.size);
                    document.getElementById('event-uploaded-url').value = data.data.url;
                } else {
                    alert('Upload failed: ' + data.message);
                    document.getElementById('event-upload-area').style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                alert('Upload failed. Please try again.');
                document.getElementById('event-upload-progress').style.display = 'none';
                document.getElementById('event-upload-area').style.display = 'block';
            });
        }
    </script>
</body>
</html>