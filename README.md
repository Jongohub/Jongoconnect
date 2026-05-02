# JongoHub – Team Contact List Management System

A centralized contact management and communication platform built with CodeIgniter 4.

---

## Tech Stack

- **Backend:** CodeIgniter 4 (PHP 8.1+)
- **Database:** MySQL
- **Frontend:** Bootstrap 5, JavaScript (AJAX)

---

## Quick Setup

### 1. Install Dependencies
```bash
cd .dist
composer install
```

### 2. Configure Environment
Edit `.env` and set your database credentials:
```
database.default.hostname = localhost
database.default.database = jongohub
database.default.username = root
database.default.password = your_password
```

### 3. Create Database
```sql
CREATE DATABASE jongohub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Run Migrations
```bash
php spark migrate
```

### 5. Seed Default Data
```bash
php spark db:seed DatabaseSeeder
```

### 6. Set Permissions (Linux/Mac)
```bash
chmod -R 777 writable/
```

### 7. Configure Web Server
Point your web server document root to `.dist/public/`

For Apache, ensure `mod_rewrite` is enabled.

---

## Default Credentials

| Role  | Email                    | Password   |
|-------|--------------------------|------------|
| Admin | Admin@gmail.com          | jongo2026  |
| User  | employee@gmail.com       | jongo2026  |


---

## URL Structure

```
/login                      → Login page
/logout                     → Logout

/admin/dashboard            → Admin dashboard
/admin/contacts             → Contact management (CRUD)
/admin/users                → User management (CRUD)
/admin/messages             → Send messages
/admin/notifications        → Send notifications
/admin/chat                 → Chat
/admin/audit-logs           → Audit logs

/user/dashboard             → User dashboard
/user/contacts              → View contacts
/user/messages              → Inbox (updates)
/user/notifications         → Notifications
/user/chat                  → Chat
/user/profile               → Edit profile
```

---

## Features

- Role-based access control (Admin / User)
- Contact management with search & filter
- User management with role assignment
- Admin → User messaging (direct + broadcast)
- Real-time notifications (AJAX polling every 15s)
- 1-on-1 chat with AJAX polling every 3s
- Full audit logging (CREATE, UPDATE, DELETE, LOGIN, LOGOUT)
- CSRF protection on all forms and AJAX requests
- Bcrypt password hashing
- XSS protection via `esc()`
- SQL injection prevention via CI4 Query Builder

---

## Project Structure

```
.dist/
├── app/
│   ├── Config/         → App, Database, Routes, Filters, Security
│   ├── Controllers/
│   │   ├── Admin/      → Dashboard, Contacts, Users, Messages,
│   │   │                 Notifications, Chat, AuditLogs
│   │   ├── User/       → Dashboard, Contacts, Messages,
│   │   │                 Notifications, Chat, Profile
│   │   └── Auth.php
│   ├── Filters/        → AdminFilter, UserFilter
│   ├── Models/         → User, Contact, Message, Notification,
│   │                     Chat, AuditLog
│   ├── Database/
│   │   ├── Migrations/ → 6 migration files
│   │   └── Seeds/      → AdminSeeder, DemoSeeder, DatabaseSeeder
│   └── Views/
│       ├── layouts/    → main.php, sidebar.php, topbar.php, _chat_room.php
│       ├── auth/       → login.php
│       ├── admin/      → dashboard, contacts, users, messages,
│       │                 notifications, chat, audit
│       └── user/       → dashboard, contacts, messages,
│                         notifications, chat, profile
├── public/
│   ├── assets/css/app.css
│   ├── assets/js/app.js
│   └── index.php
└── writable/
```
