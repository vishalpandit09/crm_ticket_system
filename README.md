# CRM Ticket Management System — Solution Architecture Documentation

## 1. Project Overview

This CRM Ticket Management System enables users to create, assign, track, update, and manage support tickets. It includes secure authentication, access control, ticket categorization, status updates, and file uploads. The project was developed using core PHP, MySQL, Bootstrap, and follows simple MVC-style separation.

---

## 2. Folder & File Structure

```
/htdocs
│── index.php
│── login.php
│── register.php
│── logout.php
│
├── tickets/
│   ├── list.php
│   ├── create.php
│   ├── view.php
│   ├── edit.php
│   └── status.php
│
├── storage/
│   └── uploads/        ← stores attachments
│
├── src/
│   ├── auth.php        ← session & protection middleware
│   └── bootstrap.php   ← DB connection
│
├── config/
│   └── config.php      ← DB credentials
│
└── sql/
    └── schema.sql      ← database creation queries
```

---

## 3. Installation Manual (Setup Guide)

### **Step 1 — Download & Extract Project**

Download project files and place them inside hosting public directory (`htdocs` or `public_html`).

### **Step 2 — Create Database**

* Open phpMyAdmin
* Create a database (example: `crm_ticket_db`)
* Import `sql/schema.sql`

### **Step 3 — Configure Database**

Modify `/config/config.php`:

```
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "crm_ticket_db");
```

(for hosting, update with actual credentials)

### **Step 4 — Ensure Upload Folder Exists**

```
/storage/uploads/
```

and has write permissions.

### **Step 5 — Run Application**

Visit in browser:

```
http://localhost/login.php
```

(or hosting domain)

---

## 4. Database Layout

### **Users Table**

| Field      | Type                | Description       |
| ---------- | ------------------- | ----------------- |
| id (PK)    | INT AUTO_INCREMENT  | Unique user ID    |
| name       | VARCHAR(100)        | User name         |
| email      | VARCHAR(120) UNIQUE | Login email       |
| password   | VARCHAR(255)        | Hashed password   |
| created_at | DATETIME            | Registration date |

### **Tickets Table**

| Field           | Type                                              | Description         |
| --------------- | ------------------------------------------------- | ------------------- |
| id (PK)         | INT AUTO_INCREMENT                                | Ticket ID           |
| name            | VARCHAR(200)                                      | Ticket title        |
| description     | TEXT                                              | Issue description   |
| status          | ENUM('pending','inprogress','completed','onhold') |                     |
| file_path       | VARCHAR(255)                                      | Attachment location |
| author_id (FK)  | INT                                               | Created by user     |
| assignee_id(FK) | INT                                               | Assigned user       |
| created_at      | DATETIME                                          |                     |
| updated_at      | DATETIME                                          |                     |
| completed_at    | DATETIME                                          |                     |
| deleted_at      | DATETIME                                          |                     |

---

## 5. Entity Relationship Diagram (ERD)

```
┌─────────────┐         ┌──────────────┐
│   USERS     │ 1     ∞ │   TICKETS    │
├─────────────┤         ├──────────────┤
│ id (PK)     │◄───────►│ author_id(FK)│
│ name        │         │ assignee_idFK│ ──► USERS.id
│ email       │         │ status        │
│ password    │         │ file_path     │
└─────────────┘         │ timestamps    │
                        └──────────────┘
```

---

## 6. Core Application Use Cases

* Users register & login securely
* Users create tickets with title, description, status & attachments
* Authors can assign to another user
* Authors can edit their own tickets
* Assignees can update status only
* Users cannot view or modify other users' tickets

---

## 7. Security Layer

* `auth.php` protects restricted pages (session-based access)
* Authorization rules inside ticket actions
* Prepared Statements prevent SQL injection
* Password hashing & verification
* Access checks in view, edit, status pages

---

## 8. Technologies Used

| Technology           | Purpose            |
| -------------------- | ------------------ |
| PHP (Core)           | Backend logic      |
| MySQL                | Database           |
| Bootstrap            | UI layout          |
| HTML / CSS           | Structure & design |
| InfinityFree hosting | Deployment         |
| phpMyAdmin           | DB Management      |

```
```
