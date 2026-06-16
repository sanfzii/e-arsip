
# UI_DESIGN.md

## Design Philosophy

**Clean, Academic, and Functional.**  
The interface is a simple admin dashboard designed for a university document archive system.

- Light theme with blue accents.
- Clean, minimal, and professional.
- Built entirely with Bootstrap 5 – minimal custom CSS.
- Responsive: works on desktop, tablet, and mobile.

---

## Design Style

- **Style:** Clean Academic Dashboard / University Information System
- **Inspiration:** Bootstrap Admin Panel patterns, Minimal Corporate UI
- **Not:** Dark mode, terminal aesthetics, developer tools

---

## Color System

| Role | Color | Hex | Usage |
|------|-------|-----|-------|
| Primary | Blue | `#0d6efd` | Navbar, primary buttons, active states, links |
| Secondary | Light Blue | `#e3f2fd` | Sidebar hover, table hover |
| Dark Text | Dark Gray | `#212529` | Headings, body text |
| Muted Text | Gray | `#6c757d` | Secondary labels, metadata |
| Background | Light Gray | `#f8f9fa` | Sidebar, table headers |
| White | White | `#ffffff` | Main content, cards |
| Border | Light Gray | `#dee2e6` | Card borders, table borders |
| Success | Green | `#198754` | Success messages |
| Danger | Red | `#dc3545` | Delete actions, error messages |
| Warning | Yellow | `#ffc107` | Warning alerts |

---

## Typography

- **Primary font:** System default – `system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif`
- **Headings:** `font-weight: 600` (semi-bold)
- **Body:** `font-weight: 400`, size `0.95rem`
- **Small text:** `0.875rem` (14px)
- **No custom fonts** – rely on Bootstrap defaults for performance

---

## Branding

### Logo Placeholder
- **Temporary icon:** `<i class="bi bi-folder2-open"></i>` (Bootstrap Icon)
- **Temporary text:** "E-Arsip Mahasiswa"
- **Future enhancement:** Custom PNG logo (optional)

---

## Layout Structure

### 1. Login Page (`/admin/login.php`)
- Centered card on a light gray background.
- Max-width: 400px.
- No sidebar, no navbar.
- Simple and clean.

```
┌─────────────────────────────────────┐
│  ┌──────────────────────────────┐   │
│  │  📁 E-Arsip Mahasiswa        │   │
│  │                              │   │
│  │  Email    [_______________]  │   │
│  │  Password [_______________]  │   │
│  │                              │   │
│  │  [ Login ]                   │   │
│  └──────────────────────────────┘   │
└─────────────────────────────────────┘
```

### 2. Dashboard Layout (After Login)
- **Top Navbar** – Blue background, brand name, logout button.
- **Left Sidebar** – Light gray, navigation links.
- **Main Content** – White background, page title + content.

```
┌─────────────────────────────────────────────────────┐
│  📁 E-Arsip Mahasiswa          [Admin] [Logout]     │  ← Navbar (blue)
├──────────┬──────────────────────────────────────────┤
│          │  Dashboard / Upload Dokumen              │  ← Breadcrumb
│ Dashboard│  ┌──────┐ ┌──────┐                       │
│ Dokumen  │  │Docs  │ │Categ │                       │
│ Upload   │  │ 12   │ │ 5    │                       │
│ Logout   │  └──────┘ └──────┘                       │
│          │                                          │
│ Sidebar  │  Recent Uploads                          │
│ (light   │  ┌──────────────────────────────────┐    │
│  gray)   │  │ Title │ Category │ Date │ Action │    │
│          │  ├──────────────────────────────────┤    │
│          │  │ ...   │ ...      │ ...  │ ...    │    │
│          │  └──────────────────────────────────┘    │
└──────────┴──────────────────────────────────────────┘
```

---

## Breadcrumb Navigation

Breadcrumb helps users understand their current location in the system.

### Dashboard Page
```html
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item active">Dashboard</li>
  </ol>
</nav>
```

### Documents List Page
```html
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item">
      <a href="/admin/dashboard.php">Dashboard</a>
    </li>
    <li class="breadcrumb-item active">Dokumen</li>
  </ol>
</nav>
```

### Upload Document Page
```html
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item">
      <a href="/admin/dashboard.php">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
      <a href="/admin/documents.php">Dokumen</a>
    </li>
    <li class="breadcrumb-item active">Upload Dokumen</li>
  </ol>
</nav>
```

---

## Navigation Menu (Indonesian)

| Menu | URL | Icon |
|------|-----|------|
| Dashboard | `/admin/dashboard.php` | `bi-speedometer2` |
| Dokumen | `/admin/documents.php` | `bi-file-earmark` |
| Upload Dokumen | `/admin/document_add.php` | `bi-upload` |
| Logout | `/admin/logout.php` | `bi-box-arrow-right` |

---

## Components

### Buttons
| Type | Class | Example |
|------|-------|---------|
| Primary | `btn btn-primary` | Upload, Login, Save |
| Danger | `btn btn-danger` | Delete |
| Outline | `btn btn-outline-secondary` | Cancel |
| Link | `btn btn-link` | Download (as link) |

**Button sizes:** Use default size (no `btn-lg` or `btn-sm` unless needed).

### Cards (Dashboard Statistics)
- **No shadow** – use `card` without shadow classes.
- Border: `1px solid #dee2e6`.
- Simple and clean.

```html
<div class="col-md-6 mb-3">
    <div class="card">
        <div class="card-body">
            <h6 class="card-subtitle text-muted text-uppercase small">Total Dokumen</h6>
            <h2 class="card-value">12</h2>
        </div>
    </div>
</div>
```

**Total Categories:** Since categories are fixed ENUM values, the dashboard can display `5` directly without a database query.

```php
$total_categories = 5; // Hardcoded: Modul Kuliah, Materi Praktikum, Surat Kampus, Tugas, Laporan
```

### Tables (Document List)
```html
<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- rows -->
        </tbody>
    </table>
</div>
```

### Forms (Document Upload)
```html
<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="title" class="form-label">Judul Dokumen</label>
        <input type="text" class="form-control" id="title" name="title" required>
    </div>
    <div class="mb-3">
        <label for="category" class="form-label">Kategori</label>
        <select class="form-select" id="category" name="category" required>
            <option value="Modul Kuliah">Modul Kuliah</option>
            <option value="Materi Praktikum">Materi Praktikum</option>
            <option value="Surat Kampus">Surat Kampus</option>
            <option value="Tugas">Tugas</option>
            <option value="Laporan">Laporan</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="file" class="form-label">File (PDF, DOC, DOCX, max 10 MB)</label>
        <input type="file" class="form-control" id="file" name="file" accept=".pdf,.doc,.docx" required>
    </div>
    <button type="submit" class="btn btn-primary">Upload</button>
    <a href="/admin/documents.php" class="btn btn-secondary">Batal</a>
</form>
```

### Alerts (Flash Messages)
```html
<div class="alert alert-success alert-dismissible fade show" role="alert">
    Dokumen berhasil diupload!
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
```

### Sidebar Navigation (Bootstrap Offcanvas for Mobile)
**Desktop:** Sidebar fixed on the left.  
**Mobile:** Sidebar becomes offcanvas.

```html
<!-- Sidebar (desktop) -->
<div class="sidebar d-none d-md-block" style="width: 250px; min-height: 100vh; background: #f8f9fa; border-right: 1px solid #dee2e6;">
    <ul class="nav nav-pills flex-column p-3">
        <!-- nav items -->
    </ul>
</div>

<!-- Offcanvas (mobile) -->
<div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="sidebarOffcanvas">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">E-Arsip Mahasiswa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="nav nav-pills flex-column">
            <!-- nav items -->
        </ul>
    </div>
</div>
```

---

## Responsive Behavior

| Breakpoint | Behavior |
|------------|----------|
| Desktop (>992px) | Sidebar visible, main content with left margin |
| Tablet (768-991px) | Sidebar collapses to offcanvas (hamburger menu) |
| Mobile (<768px) | Offcanvas sidebar, tables scroll horizontally, buttons full-width |

**Implementation:** Use Bootstrap's offcanvas component (no custom JavaScript needed).

---

## Icons

Use **Bootstrap Icons** CDN:

```html
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
```

Common icons:
- `bi-speedometer2` – Dashboard
- `bi-file-earmark` – Dokumen
- `bi-upload` – Upload
- `bi-download` – Download
- `bi-trash` – Delete
- `bi-box-arrow-right` – Logout
- `bi-folder2-open` – Logo placeholder

---

## Custom CSS (`/assets/css/custom.css`)

```css
/* =============================================
   E-Arsip Mahasiswa - Custom Styles
   Minimal overrides of Bootstrap 5
   ============================================= */

body {
    background-color: #f4f6f9;
    font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
}

/* Sidebar (desktop) */
.sidebar {
    background-color: #f8f9fa;
    border-right: 1px solid #dee2e6;
    min-height: calc(100vh - 56px);
}

.sidebar .nav-link {
    color: #212529;
    border-radius: 0.375rem;
    padding: 0.625rem 1rem;
}

.sidebar .nav-link:hover {
    background-color: #e3f2fd;
}

.sidebar .nav-link.active {
    background-color: #0d6efd;
    color: #ffffff;
}

.sidebar .nav-link i {
    margin-right: 0.75rem;
}

/* Dashboard Cards - No Shadow */
.card-value {
    font-size: 2.5rem;
    font-weight: 600;
    margin-top: 0.25rem;
    color: #212529;
}

/* Login Card */
.login-card {
    max-width: 400px;
    width: 100%;
}

/* Table hover */
.table-hover tbody tr:hover {
    background-color: #e3f2fd;
}

/* Main content - only padding, no margin */
.main-content {
    padding: 1.5rem;
}
```

---

## JavaScript (`/assets/js/custom.js`)

```javascript
// =============================================
// E-Arsip Mahasiswa - Custom JavaScript
// Vanilla JS only
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss flash alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const closeBtn = alert.querySelector('.btn-close');
            if (closeBtn) {
                closeBtn.click();
            }
        }, 5000);
    });

    // Confirm before delete
    const deleteForms = document.querySelectorAll('.delete-form');
    deleteForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus dokumen ini?')) {
                e.preventDefault();
            }
        });
    });

    // File size validation (client-side)
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const maxSize = 10 * 1024 * 1024; // 10 MB
                if (file.size > maxSize) {
                    alert('File terlalu besar. Maksimal 10 MB.');
                    this.value = '';
                }
            }
        });
    });
});
```

---

## Bootstrap 5 CDN Includes

```html
<!-- CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link rel="icon" href="/assets/img/favicon.ico">
<link href="/assets/css/custom.css" rel="stylesheet">

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/custom.js"></script>
```

---

## Page-Specific Layouts

### Login Page
- Full viewport height centered.
- No sidebar.
- Brand icon + name at top.

### Dashboard Page
- Two statistic cards: 
  - Total Dokumen (from database query)
  - Total Kategori = 5 (hardcoded)
- Table: 5 recent uploads with download buttons.

### Dokumen Page
- Table of all documents with Download and Delete buttons.

### Upload Page
- Form with title, category dropdown, file input.
- Submit and Cancel buttons.

---

## Do's and Don'ts

### Do
- ✅ Use Bootstrap 5 components and utilities
- ✅ Use Bootstrap Offcanvas for mobile sidebar
- ✅ Use `card` without shadows (clean academic look)
- ✅ Use `table-responsive` for tables
- ✅ Use system fonts for performance
- ✅ Use Indonesian menu names
- ✅ Add breadcrumb for navigation clarity
- ✅ Hardcode `$total_categories = 5` in dashboard

### Don't
- ❌ Do not use dark theme
- ❌ Do not use React, Vue, or Tailwind
- ❌ Do not add charts or heavy animations
- ❌ Do not use custom fonts (Google Fonts)
- ❌ Do not use heavy drop shadows
- ❌ Do not add unnecessary JavaScript libraries
- ❌ Do not reference Trigger.dev or other dark-mode products
- ❌ Do not use custom CSS `margin-left` for layout (use Bootstrap grid)
- ❌ Do not query database for total categories (use hardcoded 5)
