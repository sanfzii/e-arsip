<?php
// =====================================================
// Header Include
// E-Arsip Mahasiswa
// =====================================================

// Determine the current page for active sidebar highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="E-Arsip Mahasiswa - Sistem Arsip Dokumen Mahasiswa">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' - ' : ''; ?>E-Arsip Mahasiswa</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link href="/assets/css/custom.css" rel="stylesheet">
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-expand-md navbar-dark bg-primary sticky-top">
    <div class="container-fluid">
        <!-- Mobile sidebar toggle -->
        <button class="btn btn-primary d-md-none me-2" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas"
                aria-controls="sidebarOffcanvas" aria-label="Toggle sidebar">
            <i class="bi bi-list fs-5"></i>
        </button>

        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center" href="/admin/dashboard.php">
            <i class="bi bi-folder2-open me-2"></i>
            E-Arsip Mahasiswa
        </a>

        <!-- Right side: admin name + logout -->
        <div class="d-flex align-items-center">
            <span class="text-white me-3 d-none d-sm-inline">
                <i class="bi bi-person-circle me-1"></i>
                <?php echo e($_SESSION['admin_name'] ?? 'Admin'); ?>
            </span>
            <a href="/admin/logout.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
        </div>
    </div>
</nav>

<!-- Offcanvas Sidebar (Mobile) -->
<div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="sidebarOffcanvas">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">
            <i class="bi bi-folder2-open me-2"></i>E-Arsip Mahasiswa
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <ul class="nav nav-pills flex-column p-3">
            <li class="nav-item">
                <a class="nav-link <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>"
                   href="/admin/dashboard.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $currentPage === 'documents.php' ? 'active' : ''; ?>"
                   href="/admin/documents.php">
                    <i class="bi bi-file-earmark"></i> Dokumen
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $currentPage === 'document_add.php' ? 'active' : ''; ?>"
                   href="/admin/document_add.php">
                    <i class="bi bi-upload"></i> Upload Dokumen
                </a>
            </li>
            <li class="nav-item mt-3">
                <a class="nav-link text-danger" href="/admin/logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Main Layout: Sidebar + Content -->
<div class="d-flex">

    <!-- Desktop Sidebar -->
    <div class="sidebar d-none d-md-block flex-shrink-0" style="width: 250px;">
        <ul class="nav nav-pills flex-column p-3">
            <li class="nav-item">
                <a class="nav-link <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>"
                   href="/admin/dashboard.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $currentPage === 'documents.php' ? 'active' : ''; ?>"
                   href="/admin/documents.php">
                    <i class="bi bi-file-earmark"></i> Dokumen
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $currentPage === 'document_add.php' ? 'active' : ''; ?>"
                   href="/admin/document_add.php">
                    <i class="bi bi-upload"></i> Upload Dokumen
                </a>
            </li>
            <li class="nav-item mt-3">
                <a class="nav-link text-danger" href="/admin/logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content Area -->
    <div class="flex-grow-1 main-content">

        <?php
        // Display flash messages
        $flash = getFlash();
        if ($flash): ?>
            <div class="alert alert-<?php echo e($flash['type']); ?> alert-dismissible fade show" role="alert">
                <?php echo e($flash['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
