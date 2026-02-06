<?php
session_start();
require_once '../config/database.php';

// Check authentication
if (!isset($_SESSION['admin_logged_in'])) {
    Response::error('Unauthorized', 401);
}

header('Content-Type: application/json');

try {
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        Response::error('No file uploaded or upload error occurred');
    }

    $file = $_FILES['image'];
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];
    $fileType = $file['type'];

    // Get file extension
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    // Check if file type is allowed
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($fileExt, $allowedTypes)) {
        Response::error('Invalid file type. Allowed types: ' . implode(', ', $allowedTypes));
    }

    // Check file size (5MB max)
    if ($fileSize > Config::MAX_FILE_SIZE) {
        Response::error('File size too large. Maximum size: ' . (Config::MAX_FILE_SIZE / 1024 / 1024) . 'MB');
    }

    // Create upload directory if it doesn't exist
    $uploadDir = '../' . Config::UPLOAD_PATH;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Create subdirectories for organization
    $yearMonth = date('Y/m');
    $fullUploadDir = $uploadDir . $yearMonth . '/';
    if (!is_dir($fullUploadDir)) {
        mkdir($fullUploadDir, 0755, true);
    }

    // Generate unique filename
    $newFileName = uniqid() . '_' . time() . '.' . $fileExt;
    $destination = $fullUploadDir . $newFileName;

    // Move uploaded file
    if (move_uploaded_file($fileTmpName, $destination)) {
        // Generate URL for the uploaded file
        $fileUrl = Config::getBaseUrl() . '/' . Config::UPLOAD_PATH . $yearMonth . '/' . $newFileName;
        
        // Optionally resize image if it's too large
        if (in_array($fileExt, ['jpg', 'jpeg', 'png'])) {
            resizeImage($destination, $destination, 1200, 800);
        }

        Response::success('File uploaded successfully', [
            'url' => $fileUrl,
            'filename' => $newFileName,
            'size' => $fileSize,
            'type' => $fileType
        ]);
    } else {
        Response::error('Failed to move uploaded file');
    }

} catch (Exception $e) {
    Response::error('Upload error: ' . $e->getMessage());
}

/**
 * Resize image while maintaining aspect ratio
 */
function resizeImage($source, $destination, $maxWidth, $maxHeight) {
    try {
        list($originalWidth, $originalHeight, $imageType) = getimagesize($source);
        
        // Calculate new dimensions
        $ratio = min($maxWidth / $originalWidth, $maxHeight / $originalHeight);
        
        // Don't upscale images
        if ($ratio >= 1) {
            return true;
        }
        
        $newWidth = (int)($originalWidth * $ratio);
        $newHeight = (int)($originalHeight * $ratio);
        
        // Create new image
        $newImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Handle transparency for PNG and GIF
        if ($imageType == IMAGETYPE_PNG || $imageType == IMAGETYPE_GIF) {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
            imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
        }
        
        // Create source image
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                $sourceImage = imagecreatefromjpeg($source);
                break;
            case IMAGETYPE_PNG:
                $sourceImage = imagecreatefrompng($source);
                break;
            case IMAGETYPE_GIF:
                $sourceImage = imagecreatefromgif($source);
                break;
            default:
                return false;
        }
        
        // Resize
        imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);
        
        // Save resized image
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                imagejpeg($newImage, $destination, 85);
                break;
            case IMAGETYPE_PNG:
                imagepng($newImage, $destination, 8);
                break;
            case IMAGETYPE_GIF:
                imagegif($newImage, $destination);
                break;
        }
        
        // Clean up
        imagedestroy($sourceImage);
        imagedestroy($newImage);
        
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>