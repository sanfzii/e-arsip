<?php
// =====================================================
// Add Document (Upload)
// E-Arsip Mahasiswa
// =====================================================

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

// Require login
requireLogin();

$pageTitle = 'Upload Dokumen';
$csrfToken = generateCsrfToken();
$errors    = [];
$old       = ['title' => '', 'category' => ''];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Permintaan tidak valid. Silakan coba lagi.';
    } else {
        // Get form data
        $title    = trim($_POST['title'] ?? '');
        $category = $_POST['category'] ?? '';

        // Store old values for form re-population
        $old['title']    = $title;
        $old['category'] = $category;

        // ── Validate title ──
        if (empty($title)) {
            $errors[] = 'Judul dokumen wajib diisi.';
        } elseif (strlen($title) > 255) {
            $errors[] = 'Judul dokumen maksimal 255 karakter.';
        }

        // ── Validate category ──
        if (empty($category) || !in_array($category, CATEGORIES)) {
            $errors[] = 'Kategori tidak valid.';
        }

        // ── Validate file ──
        if (!isset($_FILES['file']) || $_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {
            $errors[] = 'File dokumen wajib diupload.';
        } elseif (isset($_FILES['file'])) {
            $fileValidation = validateFile($_FILES['file']);
            if (!$fileValidation['valid']) {
                $errors[] = $fileValidation['error'];
            }
        }

        // ── Process upload if no errors ──
        if (empty($errors)) {
            // Ensure upload directory exists
            ensureUploadDir();

            // Generate unique filename
            $originalName = $_FILES['file']['name'];
            $uniqueName   = generateUniqueFilename($originalName);
            $uploadPath   = UPLOAD_DIR . $uniqueName;
            $relativePath = 'uploads/documents/' . $uniqueName;

            // Move uploaded file
            if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadPath)) {
                // Insert into database using prepared statement
                $stmt = $conn->prepare('INSERT INTO documents (title, category, filename, filepath) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('ssss', $title, $category, $originalName, $relativePath);

                if ($stmt->execute()) {
                    setFlash('success', 'Dokumen berhasil diupload.');
                    $stmt->close();
                    $conn->close();
                    header('Location: /admin/documents.php');
                    exit;
                } else {
                    $errors[] = 'Gagal menyimpan dokumen ke database.';
                    // Clean up uploaded file on DB failure
                    if (file_exists($uploadPath)) {
                        unlink($uploadPath);
                    }
                }
                $stmt->close();
            } else {
                $errors[] = 'Gagal mengupload file. Silakan coba lagi.';
            }
        }
    }
}

$conn->close();

// Include header
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/admin/dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="/admin/documents.php">Dokumen</a></li>
        <li class="breadcrumb-item active">Upload Dokumen</li>
    </ol>
</nav>

<h1 class="h4 fw-semibold mb-4">Upload Dokumen</h1>

<!-- Error Messages -->
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            <?php foreach ($errors as $err): ?>
                <li><?php echo e($err); ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Upload Form -->
<div class="card">
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data" id="uploadForm">
            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">

            <!-- Title -->
            <div class="mb-3">
                <label for="title" class="form-label">Judul Dokumen <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title"
                       placeholder="Masukkan judul dokumen"
                       maxlength="255" required
                       value="<?php echo e($old['title']); ?>">
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                <select class="form-select" id="category" name="category" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach (CATEGORIES as $cat): ?>
                        <option value="<?php echo e($cat); ?>"
                                <?php echo ($old['category'] === $cat) ? 'selected' : ''; ?>>
                            <?php echo e($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- File Upload -->
            <div class="mb-4">
                <label for="file" class="form-label">File Dokumen <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="file" name="file"
                       accept=".pdf,.doc,.docx" required>
                <div class="form-text">Format: PDF, DOC, DOCX. Maksimal 10 MB.</div>
            </div>

            <!-- Buttons -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary" id="btnUpload">
                    <i class="bi bi-upload me-1"></i> Upload
                </button>
                <a href="/admin/documents.php" class="btn btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
