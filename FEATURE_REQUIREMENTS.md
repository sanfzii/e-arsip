# FEATURE_REQUIREMENTS.md

## User Roles
This system has **only one role**:
- **Admin** – The sole user with full access to all features.

No student accounts, no multi-user system, no approval workflows, no notifications.

## Authentication Features

### 1. Admin Login
- **URL:** `/admin/login.php`
- **Method:** POST
- **Fields:** 
  - `email` – required
  - `password` – required
- **Session:** On success:
  ```php
  $_SESSION['admin_logged_in'] = true;
  $_SESSION['admin_id'] = $user['id'];
  $_SESSION['admin_name'] = $user['nama'];
  ```
- **Redirect:** To `/admin/dashboard.php`
- **Security:**
  - Session regeneration: `session_regenerate_id(true)`
  - Generic error messages
  - CSRF token on login form

### 2. Admin Logout
- **URL:** `/admin/logout.php`
- **Action:** Destroy session
- **Redirect:** To `/admin/login.php`

---

## Dashboard Features (`/admin/dashboard.php`)

### Statistics Cards
Display two cards with real-time database counts:
1. **Total Documents** – count from `documents` table
2. **Total Categories** – count of distinct categories (ENUM values with documents)

### Recent Uploads
Table showing latest 5 documents:
- Title
- Category
- Upload date (formatted)
- Download button (icon)

---

## Document Management Features

### 1. Document List (`/admin/documents.php`)
- **Table columns:**
  - ID
  - Title
  - Category
  - Description (truncated)
  - Upload Date
  - Actions: Download, Delete
- **Search:** By Title (text input, LIKE '%keyword%')
- **No pagination** – simple list with all documents (or use simple LIMIT if needed)

### 2. Add Document (`/admin/document_add.php`)
- **Fields:**
  - `title` – required, max 255 characters
  - `category` – required, dropdown from ENUM values
  - `description` – optional, textarea
  - `file_upload` – required, file input

- **Category ENUM Values:**
  ```php
  'Modul Kuliah',
  'Materi Praktikum',
  'Surat Kampus',
  'Tugas',
  'Laporan'
  ```

- **File Validation Rules:**
  | Rule | Value |
  |------|-------|
  | Allowed Extensions | `.pdf`, `.doc`, `.docx` |
  | Allowed MIME Types | `application/pdf`, `application/msword`, `application/vnd.openxmlformats-officedocument.wordprocessingml.document` |
  | Max File Size | 10 MB (10,485,760 bytes) |
  | Validation Method | `finfo_file(FILEINFO_MIME_TYPE)` + extension check |
  | File Naming | `{timestamp}_{random}_{original_filename}` |

- **File Storage:**
  - Directory: `/uploads/documents/`
  - Permissions: 755
  - Store relative path in database: `uploads/documents/1734567890_a1b2c3_laporan.pdf`

- **Redirect:** To `/admin/documents.php` with flash message.

### 3. Delete Document (`/admin/document_delete.php?id=X`)
- **Action:**
  1. Fetch document record from database.
  2. Delete physical file using `unlink($filepath)`.
  3. Delete database record.
- **Error handling:** If file doesn't exist, still delete database record.
- **Redirect:** To `/admin/documents.php` with flash message.

### 4. Download Document (`/admin/document_download.php?id=X`)
- **Action:**
  1. Fetch document record.
  2. Check if file exists on disk.
  3. Send to browser with appropriate headers.
  4. If not exists, show 404 error or redirect with error message.

---

## Flash Messages System

Session-based flash messages for all operations:

```php
$_SESSION['flash'] = ['type' => 'success', 'message' => 'Document uploaded successfully.'];
```

Display in layout and clear after showing.

---

## Validation Rules Summary

| Field | Rule |
|-------|------|
| `title` | Required, max 255 chars |
| `category` | Required, must be valid ENUM value |
| `description` | Optional, max 500 chars |
| `file_upload` | Required, max 10 MB, PDF/DOC/DOCX only |

---

## Security Requirements (Summary)

| Threat | Mitigation |
|--------|------------|
| SQL Injection | Prepared statements (MySQLi) on ALL queries |
| Password Breach | `password_hash()` + `password_verify()` |
| XSS | `htmlspecialchars()` on ALL output |
| CSRF | Token on every form |
| Session Fixation | `session_regenerate_id(true)` on login |
| File Upload RCE | Validate MIME, rename file, restrict extensions |
| File Upload Size | 10 MB limit (server-side) |

---

## Non-Features (Explicitly Excluded)
- ❌ Email notifications
- ❌ Mail server
- ❌ Multi-user system
- ❌ Student accounts
- ❌ Registration page
- ❌ Edit document
- ❌ Edit category
- ❌ Category management table (ENUM only)
- ❌ Approval workflows
- ❌ Status tracking
- ❌ REST API
- ❌ JWT or OAuth
- ❌ Charts or analytics
- ❌ Pagination for documents (simple list)
- ❌ Rate limiting

---

## Performance Considerations
- **Database:** Only 2 tables (`users` and `documents`).
- **ENUM for categories** – no JOIN needed, faster queries.
- **Simple queries** – no complex joins.
- **Minimal indexing** – only on `title` for search.

---

## Summary of Features

| Feature | Status |
|---------|--------|
| Admin Login | ✅ |
| Admin Logout | ✅ |
| Dashboard (2 stats + recent uploads) | ✅ |
| Upload Document | ✅ |
| View Document List | ✅ |
| Search Document (by title) | ✅ |
| Download Document | ✅ |
| Delete Document | ✅ (with file cleanup) |
| Edit Document | ❌ |
| Category Management (CRUD) | ❌ (ENUM only) |
| Pagination | ❌ (simple list) |
| Rate Limiting | ❌ |
| Email | ❌ |
| Student Accounts | ❌ |
```