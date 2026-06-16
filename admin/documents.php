<?php
// =====================================================
// Document List
// E-Arsip Mahasiswa
// =====================================================

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

// Require login
requireLogin();

$pageTitle = 'Dokumen';

// ── Search functionality ──
$search    = trim($_GET['search'] ?? '');
$documents = [];

if (!empty($search)) {
    // Search by title using prepared statement
    $stmt = $conn->prepare('SELECT id, title, category, filename, created_at FROM documents WHERE title LIKE CONCAT(\'%\', ?, \'%\') ORDER BY created_at DESC');
    $stmt->bind_param('s', $search);
} else {
    // Get all documents
    $stmt = $conn->prepare('SELECT id, title, category, filename, created_at FROM documents ORDER BY created_at DESC');
}

$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $documents[] = $row;
}
$stmt->close();
$conn->close();

// CSRF token for delete forms
$csrfToken = generateCsrfToken();

// Include header
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/admin/dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Dokumen</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 fw-semibold mb-0">Daftar Dokumen</h1>
    <a href="/admin/document_add.php" class="btn btn-primary">
        <i class="bi bi-upload me-1"></i> Upload Dokumen
    </a>
</div>

<!-- Search Bar -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="" class="row g-2 align-items-end" id="searchForm">
            <div class="col-md-8 col-sm-7">
                <label for="search" class="form-label small text-muted">Cari Dokumen</label>
                <input type="text" class="form-control" id="search" name="search"
                       placeholder="Cari berdasarkan judul..."
                       value="<?php echo e($search); ?>">
            </div>
            <div class="col-md-4 col-sm-5">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    <?php if (!empty($search)): ?>
                        <a href="/admin/documents.php" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i> Reset
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Documents Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (count($documents) > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0" id="documentsTable">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Nama File</th>
                            <th>Tanggal Upload</th>
                            <th style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documents as $index => $doc): ?>
                            <tr>
                                <td class="text-muted"><?php echo $index + 1; ?></td>
                                <td class="fw-medium"><?php echo e($doc['title']); ?></td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                        <?php echo e($doc['category']); ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?php echo e($doc['filename']); ?></td>
                                <td class="text-muted small"><?php echo formatDate($doc['created_at']); ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <!-- Download Button -->
                                        <a href="/admin/document_download.php?id=<?php echo (int)$doc['id']; ?>"
                                           class="btn btn-sm btn-outline-primary" title="Download">
                                            <i class="bi bi-download"></i>
                                        </a>

                                        <!-- Delete Button -->
                                        <form method="POST" action="/admin/document_delete.php" class="delete-form d-inline">
                                            <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                                            <input type="hidden" name="id" value="<?php echo (int)$doc['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                <?php if (!empty($search)): ?>
                    Tidak ada dokumen ditemukan untuk pencarian "<strong><?php echo e($search); ?></strong>".
                <?php else: ?>
                    Belum ada dokumen. <a href="/admin/document_add.php">Upload dokumen pertama</a>.
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if (count($documents) > 0): ?>
    <div class="text-muted small mt-2">
        Menampilkan <?php echo count($documents); ?> dokumen<?php echo !empty($search) ? ' untuk pencarian "' . e($search) . '"' : ''; ?>.
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
