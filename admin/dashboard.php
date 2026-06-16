<?php
// =====================================================
// Admin Dashboard
// E-Arsip Mahasiswa
// =====================================================

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

// Require login
requireLogin();

$pageTitle = 'Dashboard';

// ── Statistics ──

// Total documents (from database)
$stmtTotal = $conn->prepare('SELECT COUNT(*) AS total FROM documents');
$stmtTotal->execute();
$resultTotal     = $stmtTotal->get_result();
$totalDocuments  = $resultTotal->fetch_assoc()['total'];
$stmtTotal->close();

// Total categories (hardcoded: 5 ENUM values)
$totalCategories = 5;

// ── Recent Uploads (latest 5) ──
$stmtRecent = $conn->prepare('SELECT id, title, category, filename, created_at FROM documents ORDER BY created_at DESC LIMIT 5');
$stmtRecent->execute();
$resultRecent  = $stmtRecent->get_result();
$recentUploads = [];
while ($row = $resultRecent->fetch_assoc()) {
    $recentUploads[] = $row;
}
$stmtRecent->close();

$conn->close();

// Include header (with sidebar and navbar)
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
</nav>

<h1 class="h4 fw-semibold mb-4">Dashboard</h1>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-subtitle text-muted text-uppercase small">
                    <i class="bi bi-file-earmark me-1"></i> Total Dokumen
                </h6>
                <h2 class="card-value"><?php echo (int)$totalDocuments; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-subtitle text-muted text-uppercase small">
                    <i class="bi bi-tag me-1"></i> Total Kategori
                </h6>
                <h2 class="card-value"><?php echo $totalCategories; ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Recent Uploads -->
<div class="card">
    <div class="card-header bg-white">
        <h6 class="mb-0 fw-semibold">
            <i class="bi bi-clock-history me-1"></i> Upload Terbaru
        </h6>
    </div>
    <div class="card-body p-0">
        <?php if (count($recentUploads) > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal Upload</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentUploads as $doc): ?>
                            <tr>
                                <td><?php echo e($doc['title']); ?></td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                        <?php echo e($doc['category']); ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?php echo formatDate($doc['created_at']); ?></td>
                                <td>
                                    <a href="/admin/document_download.php?id=<?php echo (int)$doc['id']; ?>"
                                       class="btn btn-sm btn-outline-primary" title="Download">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center text-muted py-4">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Belum ada dokumen yang diupload.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
