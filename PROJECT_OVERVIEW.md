# PROJECT_OVERVIEW.md

## Project Name
**E-Arsip Mahasiswa** (Student Document Archive System)

## Objective
A lightweight document archive system built as a Cloud Computing university assignment. This application demonstrates core cloud deployment skills on AWS EC2 with a simple, single-user administrative interface.

## Target User
- **Admin** – the sole user responsible for uploading, managing, and organizing documents.

## Technology Stack (Mandatory)
- PHP 8.x (Native, no frameworks)
- MariaDB 10.5+
- Apache 2.4+
- Bootstrap 5 (CDN)
- HTML5, CSS3, Vanilla JavaScript
- MySQLi with **prepared statements**

## Infrastructure Stack (Cloud Deployment)
- AWS EC2 (Free Tier, 1 GB RAM, 1 vCPU)
- Docker Compose (two containers: web + db)
- Domain: `sanrozii.my.id`
- SSL/TLS (Let's Encrypt)
- FTP Server (vsftpd) – installed on host OS

## Strict Constraints (DO NOT USE)
- ❌ Laravel, React, Vue, Node.js, Tailwind CSS
- ❌ External APIs
- ❌ Mail server (Postfix, Dovecot, Roundcube)
- ❌ SMTP, email notifications
- ❌ JWT, OAuth, REST API
- ❌ Multi-user system (only admin)
- ❌ Registration page
- ❌ Approval workflows
- ❌ Notification systems
- ❌ Bind9 (DNS managed via Exabytes panel)

## Core Concept
This system allows an administrator to:
- Upload and manage documents (PDF, DOC, DOCX, max 10 MB)
- Organize documents by category (using predefined ENUM values)
- View, download, and delete documents
- Simple dashboard with statistics

## Key Characteristics
- **Single user** – admin only (no student accounts)
- **Lightweight** – optimized for 1 GB RAM VPS
- **Secure** – password hashing, prepared statements, CSRF protection, file validation
- **Academic UI** – Bootstrap 5, blue/white/light gray theme
- **Responsive** – works on desktop, tablet, and mobile

## High-Level Workflow
1. Admin logs in (hardcoded credentials from database seed).
2. Admin views dashboard with total documents and total categories.
3. Admin uploads documents (select category from ENUM, provide title/description, upload file).
4. Admin views document list with search by title.
5. Admin downloads or deletes documents (with file cleanup).

## Docker Requirement
- **Minimum two containers** in Docker Compose:
  - `web` – Apache + PHP 8.x
  - `db` – MariaDB 10.5+
- vsftpd is installed directly on the host OS, NOT inside Docker.

## Deployment Architecture Summary
```
AWS EC2 (1 GB RAM)
│
├── Docker Compose
│   ├── web (Apache + PHP 8.x)
│   └── db (MariaDB 10.5+)
│
├── SSL (Let's Encrypt) – sanrozii.my.id
│
└── FTP (vsftpd) – installed on host OS
```

## Important for AI
- This is a **university assignment**, not a commercial product.
- Keep code flat, simple, and easy to read.
- **No mail server, no email, no notifications.**
- **Only one user role: admin.**
- **Only two database tables: users and documents.**
- **Categories are ENUM values, not a separate table.**
- Generate code **incrementally** (database → auth → dashboard → documents → deployment).
- All database queries must use prepared statements.
- File uploads must be validated (size, MIME type, extension).