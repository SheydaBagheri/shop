<?php
/**
 * Admin Helper Functions
 * Utility functions for admin panel
 */

/**
 * Sanitize and escape HTML output
 */
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Redirect to admin page
 */
function redirectAdmin($path, $params = []) {
    $url = ADMIN_URL . $path;
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }
    header('Location: ' . $url);
    exit;
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,  // 'success', 'error', 'warning', 'info'
        'message' => $message,
        'timestamp' => time()
    ];
}

/**
 * Get and clear flash message
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Check if user has permission
 */
function hasPermission($required_role = null) {
    if (!isset($_SESSION['admin_id'])) {
        return false;
    }
    
    if ($required_role === null) {
        return true;
    }
    
    $user_role = $_SESSION['admin_role'] ?? null;
    
    // Role hierarchy: super_admin > admin > manager
    $role_hierarchy = [
        ROLE_SUPER_ADMIN => 3,
        ROLE_ADMIN => 2,
        ROLE_MANAGER => 1
    ];
    
    return isset($role_hierarchy[$user_role]) && 
           $role_hierarchy[$user_role] >= $role_hierarchy[$required_role];
}

/**
 * Generate slug from string
 */
function generateSlug($string) {
    // Convert to lowercase
    $slug = strtolower($string);
    
    // Replace spaces with hyphens
    $slug = str_replace(' ', '-', $slug);
    
    // Remove special characters
    $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
    
    // Replace multiple hyphens with single hyphen
    $slug = preg_replace('/-+/', '-', $slug);
    
    // Remove leading/trailing hyphens
    $slug = trim($slug, '-');
    
    return $slug;
}

/**
 * Validate image upload
 */
function validateImageUpload($file) {
    $errors = [];
    
    if (empty($file) || $file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Failed to upload file';
        return $errors;
    }
    
    // Check file size
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        $errors[] = 'File size exceeds maximum allowed (' . formatBytes(MAX_UPLOAD_SIZE) . ')';
    }
    
    // Check file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!isset(ALLOWED_IMAGE_MIMES[$mime_type])) {
        $errors[] = 'Invalid file type. Allowed types: ' . implode(', ', ALLOWED_IMAGE_TYPES);
    }
    
    // Validate it's actually an image
    if (!getimagesize($file['tmp_name'])) {
        $errors[] = 'File is not a valid image';
    }
    
    return $errors;
}

/**
 * Save uploaded image
 */
function saveUploadedImage($file, $destination_path) {
    $errors = validateImageUpload($file);
    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors];
    }
    
    // Generate unique filename
    $extension = ALLOWED_IMAGE_MIMES[finfo_file(finfo_open(FILEINFO_MIME_TYPE), $file['tmp_name'])];
    $filename = uniqid('img_') . '_' . time() . '.' . $extension;
    
    // Ensure directory exists
    if (!is_dir($destination_path)) {
        mkdir($destination_path, 0755, true);
    }
    
    $full_path = $destination_path . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $full_path)) {
        return [
            'success' => true,
            'filename' => $filename,
            'path' => $full_path
        ];
    }
    
    return ['success' => false, 'errors' => ['Failed to save image']];
}

/**
 * Delete image file
 */
function deleteImageFile($file_path) {
    if (file_exists($file_path)) {
        return @unlink($file_path);
    }
    return true;
}

/**
 * Format bytes to human readable
 */
function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    
    return round($bytes, $precision) . ' ' . $units[$pow];
}

/**
 * Format currency
 */
function formatCurrency($amount) {
    return number_format($amount, 2, '.', ',');
}

/**
 * Validate input
 */
function validateInput($data, $rules) {
    $errors = [];
    
    foreach ($rules as $field => $field_rules) {
        $value = isset($data[$field]) ? $data[$field] : '';
        
        if (strpos($field_rules, 'required') !== false && empty($value)) {
            $errors[$field] = ucfirst($field) . ' is required';
            continue;
        }
        
        if (strpos($field_rules, 'email') !== false && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $errors[$field] = 'Invalid email format';
        }
        
        if (strpos($field_rules, 'numeric') !== false && !empty($value) && !is_numeric($value)) {
            $errors[$field] = ucfirst($field) . ' must be numeric';
        }
        
        if (preg_match('/min:(\d+)/', $field_rules, $matches)) {
            if (!empty($value) && strlen($value) < $matches[1]) {
                $errors[$field] = ucfirst($field) . ' must be at least ' . $matches[1] . ' characters';
            }
        }
        
        if (preg_match('/max:(\d+)/', $field_rules, $matches)) {
            if (!empty($value) && strlen($value) > $matches[1]) {
                $errors[$field] = ucfirst($field) . ' must not exceed ' . $matches[1] . ' characters';
            }
        }
    }
    
    return $errors;
}
