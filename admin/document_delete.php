<?php
// =====================================================
// Delete Document
// E-Arsip Mahasiswa
// =====================================================

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

// Require login
requireLogin();

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/documents.php');
    exit;
}

// Validate CSRF token
if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
    setFlash('danger', 'Permintaan tidak valid.');
    header('Location: /admin/documents.php');
    exit;
}

// Get document ID
$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    setFlash('danger', 'ID dokumen tidak valid.');
    header('Location: /admin/documents.php');
    exit;
}

// Fetch document record to get filepath
$stmt = $conn->prepare('SELECT id, filepath FROM documents WHERE id = ?');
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

// Delete physical file (if it exists)
$filePath = BASE_PATH . '/' . $document['filepath'];
if (file_exists($filePath)) {
    unlink($filePath);
}

// Delete database record
$stmtDelete = $conn->prepare('DELETE FROM documents WHERE id = ?');
$stmtDelete->bind_param('i', $id);

if ($stmtDelete->execute()) {
    setFlash('success', 'Dokumen berhasil dihapus.');
} else {
    setFlash('danger', 'Gagal menghapus dokumen.');
}

$stmtDelete->close();
$conn->close();

header('Location: /admin/documents.php');
exit;
