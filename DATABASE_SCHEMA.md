# DATABASE_SCHEMA.md

## Database Engine
- **MariaDB 10.5+** (compatible with MySQL 5.7+)
- **Storage Engine:** InnoDB

## Database Name
`earsip_mahasiswa`

## Character Set
- `utf8mb4`
- Collation: `utf8mb4_unicode_ci`

---

## Overview
This database uses only **2 tables**:
1. `users` – stores the admin account
2. `documents` – stores document metadata and file paths

No categories table – categories are stored as an ENUM.

---

## Table: `users`

Stores the single admin account.

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| `id` | INT(11) | NO | AUTO_INCREMENT | Primary key |
| `nama` | VARCHAR(100) | NO | - | Admin full name |
| `email` | VARCHAR(100) | NO | - | Login email – UNIQUE |
| `password` | VARCHAR(255) | NO | - | Hashed password (password_hash) |
| `created_at` | TIMESTAMP | NO | CURRENT_TIMESTAMP | Account creation timestamp |

**Indexes:**
- `PRIMARY KEY` (`id`)
- `UNIQUE KEY idx_email` (`email`)

**SQL:**
```sql
CREATE TABLE users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## Table: `documents`

Stores all uploaded documents.

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| `id` | INT(11) | NO | AUTO_INCREMENT | Primary key |
| `title` | VARCHAR(255) | NO | - | Document title |
| `category` | ENUM('Modul Kuliah','Materi Praktikum','Surat Kampus','Tugas','Laporan') | NO | - | Document category |
| `filename` | VARCHAR(255) | NO | - | Original filename (for display) |
| `filepath` | VARCHAR(255) | NO | - | Relative path to file (e.g., uploads/documents/1734567890_a1b2c3_laporan.pdf) |
| `created_at` | TIMESTAMP | NO | CURRENT_TIMESTAMP | Upload timestamp |

**Indexes:**
- `PRIMARY KEY` (`id`)
- (No additional indexes needed for this small dataset)

**SQL:**
```sql
CREATE TABLE documents (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    category ENUM('Modul Kuliah', 'Materi Praktikum', 'Surat Kampus', 'Tugas', 'Laporan') NOT NULL,
    filename VARCHAR(255) NOT NULL,
    filepath VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## Relationships

```
users
  └── (no direct relationship – admin only)

documents
  └── (self-contained – no foreign keys)
```

**No foreign keys** – the system is intentionally simple. Categories are ENUM values.

---

## Seed Data (Default Admin)

Insert default admin account so the system is usable immediately after deployment.

**Credentials:**
- Email: `admin@earsip.test`
- Password: `admin123` (hashed)

**Hash generation (PHP):**
```php
password_hash('admin123', PASSWORD_DEFAULT);
// Example output (BCRYPT, cost 10):
// $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
```

**SQL:**
```sql
-- Default admin (password: admin123)
INSERT INTO users (nama, email, password) VALUES
('Administrator', 'admin@earsip.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
```

---

## Complete SQL File (`earsip_mahasiswa.sql`)

```sql
-- =====================================================
-- Database: earsip_mahasiswa
-- MariaDB 10.5+
-- =====================================================

CREATE DATABASE IF NOT EXISTS earsip_mahasiswa;
USE earsip_mahasiswa;

-- -----------------------------------------------------
-- Table: users
-- -----------------------------------------------------
CREATE TABLE users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: documents
-- -----------------------------------------------------
CREATE TABLE documents (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    category ENUM('Modul Kuliah', 'Materi Praktikum', 'Surat Kampus', 'Tugas', 'Laporan') NOT NULL,
    filename VARCHAR(255) NOT NULL,
    filepath VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Seed Data
-- -----------------------------------------------------
-- Admin (password: admin123)
INSERT INTO users (nama, email, password) VALUES
('Administrator', 'admin@earsip.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
```

---

## Database User (for Application)

Create a dedicated database user with minimal privileges:

```sql
CREATE USER 'earsip_user'@'localhost' IDENTIFIED BY 'secure_password_here';
GRANT SELECT, INSERT, UPDATE, DELETE ON earsip_mahasiswa.* TO 'earsip_user'@'localhost';
FLUSH PRIVILEGES;
```

**DO NOT use root** in the application.

---

## Backup & Restore Commands (for Deployment Guide)

**Backup:**
```bash
mysqldump -u root -p earsip_mahasiswa > /backup/earsip_mahasiswa_$(date +%Y%m%d).sql
```

**Restore:**
```bash
mysql -u root -p earsip_mahasiswa < /path/to/backup.sql
```

---

## Quick Database Queries (Reference for AI)

### Dashboard Statistics
```sql
-- Total documents
SELECT COUNT(*) AS total FROM documents;

-- Total categories (fixed: 5)
-- No query needed – just display 5
```

### Recent Uploads (latest 5)
```sql
SELECT id, title, category, filename, created_at 
FROM documents 
ORDER BY created_at DESC 
LIMIT 5;
```

### Search Documents by Title
```sql
SELECT * FROM documents 
WHERE title LIKE CONCAT('%', ?, '%') 
ORDER BY created_at DESC;
```

### Delete Document (with file cleanup in PHP)
```sql
-- Get filepath first
SELECT filepath FROM documents WHERE id = ?;

-- Then delete record
DELETE FROM documents WHERE id = ?;
```

### Get Document by ID (for download)
```sql
SELECT id, title, filename, filepath FROM documents WHERE id = ?;
```

---

## Schema Change Log

| Version | Changes |
|---------|---------|
| 1.0 | Initial schema: 2 tables (users, documents), ENUM for categories |
| 1.1 | Removed `description` column, removed sample documents, removed index on `title` |

---

## File Storage Structure

```
/uploads/
└── documents/
    ├── 1734567890_a1b2c3_modul_web.pdf
    ├── 1734567891_d4e5f6_panduan_pkl.pdf
    └── 1734567892_g7h8i9_laporan_proyek.pdf
```

- All files stored in `uploads/documents/`
- Filename format: `{timestamp}_{random}_{original_filename}`
- Relative path stored in `documents.filepath`
```