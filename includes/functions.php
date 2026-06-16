<?php
// =====================================================
// Helper Functions
// E-Arsip Mahasiswa
// =====================================================

session_start();

// Base path (root of the application)
define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_DIR', BASE_PATH . '/uploads/documents/');

// Allowed file types
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx']);
define('ALLOWED_MIME_TYPES', [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
]);
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10 MB

// Document categories (ENUM values)
define('CATEGORIES', [
    'Modul Kuliah',
    'Materi Praktikum',
    'Surat Kampus',
    'Tugas',
    'Laporan'
]);

/**
 * Check if admin is logged in, redirect to login if not.
 */
function requireLogin()
{
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: /admin/login.php');
        exit;
    }
}

/**
 * Generate a CSRF token and store it in the session.
 */
function generateCsrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate a CSRF token from a POST request.
 */
function validateCsrfToken($token)
{
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

/**
 * Set a flash message in the session.
 */
function setFlash($type, $message)
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message
    ];
}

/**
 * Get and clear the flash message.
 */
function getFlash()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Escape output to prevent XSS.
 */
function e($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Format a datetime string to Indonesian format.
 */
function formatDate($datetime)
{
    $timestamp = strtotime($datetime);
    return date('d M Y, H:i', $timestamp);
}

/**
 * Validate uploaded file.
 * Returns an array: ['valid' => bool, 'error' => string|null]
 */
function validateFile($file)
{
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'error' => 'Terjadi kesalahan saat mengupload file.'];
    }

    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['valid' => false, 'error' => 'Ukuran file melebihi batas maksimal 10 MB.'];
    }

    // Check file extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        return ['valid' => false, 'error' => 'Tipe file tidak diizinkan. Hanya PDF, DOC, dan DOCX.'];
    }

    // Check MIME type using finfo
    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    if (!in_array($mimeType, ALLOWED_MIME_TYPES)) {
        return ['valid' => false, 'error' => 'Tipe file tidak valid.'];
    }

    return ['valid' => true, 'error' => null];
}

/**
 * Generate a unique filename for uploaded files.
 * Format: {timestamp}_{random}_{sanitized_original}
 */
function generateUniqueFilename($originalName)
{
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $baseName  = pathinfo($originalName, PATHINFO_FILENAME);

    // Sanitize the base name: keep only alphanumeric, dashes, underscores
    $baseName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $baseName);
    $baseName = substr($baseName, 0, 50); // Limit length

    $timestamp = time();
    $random    = substr(bin2hex(random_bytes(3)), 0, 6);

    return "{$timestamp}_{$random}_{$baseName}.{$extension}";
}

/**
 * Ensure the upload directory exists.
 */
function ensureUploadDir()
{
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
}
