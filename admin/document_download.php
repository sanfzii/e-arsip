<?php
// =====================================================
// Download Document
// E-Arsip Mahasiswa
// =====================================================

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

// Require login
requireLogin();

// Get document ID from query string
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    setFlash('danger', 'ID dokumen tidak valid.');
    header('Location: /admin/documents.php');
    exit;
}

// Fetch document record
$stmt = $conn->prepare('SELECT id, title, filename, filepath FROM documents WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    setFlash('danger', 'Dokumen tidak ditemukan.');
    header('Location: /admin/documents.php');
    exit;
}

$document = $result->fetch_assoc();
$stmt->close();
$conn->close();

// Build full file path
$filePath = BASE_PATH . '/' . $document['filepath'];

// Check if file exists on disk
if (!file_exists($filePath)) {
    setFlash('danger', 'File tidak ditemukan di server.');
    header('Location: /admin/documents.php');
    exit;
}

// Determine MIME type
$finfo    = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($filePath);

// Send file to browser for download
header('Content-Type: ' . $mimeType);
header('Content-Disposition: attachment; filename="' . basename($document['filename']) . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');

// Clear output buffer and read file
ob_clean();
flush();
readfile($filePath);
exit;
