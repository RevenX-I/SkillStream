# ⚡ SkillStream - Professional E-Learning Platform

![SkillStream Hero](assets/images/skillstream_banner.png)
*(Note: Upload a screenshot of your new Homepage here)*

## 🚀 Project Overview
**SkillStream** is a full-stack Learning Management System (LMS) designed to mimic real-world platforms like Coursera or Udemy. Built from scratch using **core PHP (OOP)** and **MySQL**, it focuses on performance, security, and a modern "Glassmorphism" UI.

Unlike simple CRUD apps, SkillStream features **Role-Based Access Control (RBAC)**, **Live Search via AJAX**, and **Secure Authentication**, making it a robust solution for online education.

---

## 🛠️ Tech Stack
* **Backend:** PHP 8.2 (PDO for secure database interactions)
* **Database:** MySQL / MariaDB (Relational Schema)
* **Frontend:** HTML5, CSS3, JavaScript (jQuery)
* **Frameworks:** Bootstrap 5 (Responsive Layout), AOS (Animations), SweetAlert2 (UI Notifications)
* **Server:** Apache (Deployed on **Kali Linux**)

---

## ✨ Key Features
### 1. 🔐 Secure Authentication System
* **Password Hashing:** Uses `password_hash()` (Bcrypt) to ensure no plain-text passwords are stored.
* **Session Management:** Protected routes (Dashboard, Classroom) automatically redirect unauthorized users.
* **Registration/Login:** Beautiful glassmorphism forms with real-time validation and animated popups.

### 2. 🎓 Course Management (CMS)
* **Admin Dashboard:** Instructors can upload courses with thumbnails, descriptions, and prices.
* **Dynamic Content:** The homepage automatically fetches and displays the latest courses from the MySQL database.
* **File Handling:** Secure image upload system with unique file naming to prevent conflicts.

### 3. 🎥 Interactive "Netflix-Style" Classroom
* **Split-Screen Player:** Custom video player interface with a sticky lesson sidebar.
* **Progress Logic:** Highlights the currently active lesson dynamically.
* **Security:** Lessons are locked behind a login wall—direct URL access is blocked.

### 4. ⚡ Instant Live Search
* **AJAX-Powered:** Users can filter courses by title or keyword *instantly* without reloading the page.
* **Smooth UX:** The grid updates in real-time as you type.

---

## 📸 Screenshots
| **Modern Homepage** | **Secure Login** |
|:---:|:---:|
| ![Home](assets/images/screenshot_home.png) | ![Login](assets/images/screenshot_login.png) |

| **Video Classroom** | **Admin Panel** |
|:---:|:---:|
| ![Classroom](assets/images/screenshot_class.png) | ![Admin](assets/images/screenshot_admin.png) |

---

## ⚙️ Installation Guide
Want to run this locally? Follow these steps:

1.  **Clone the Repo**
    ```bash
    git clone [https://github.com/yourusername/skillstream.git](https://github.com/yourusername/skillstream.git)
    ```

2.  **Import the Database**
    * Open phpMyAdmin or MySQL CLI.
    * Create a database named `skillstream_db`.
    * Import the `database.sql` file provided in the root folder.

3.  **Configure Database**
    * Edit `config/db.php` and update your MySQL credentials:
    ```php
    $host = 'localhost';
    $dbname = 'skillstream_db';
    $username = 'root'; // Your DB User
    $password = ''; // Your DB Password
    ```

4.  **Run the Project**
    * Place the folder in your server's root (e.g., `/var/www/html/` or `htdocs`).
    * Visit `http://localhost/skillstream` in your browser.

---

## 🛡️ Security Measures Implemented
* **SQL Injection Prevention:** 100% usage of Prepared Statements.
* **XSS Protection:** Output escaping using `htmlspecialchars()`.
* **CSRF Protection:** (Planned for v2.0).
* **Directory Traversal Protection:** Validated file uploads.

---

## 👨‍💻 Author
Built with ❤️ by **Gourav Chatterjee**
* **LinkedIn:** https://www.linkedin.com/in/gourav-chatterjee-1b41ab373/
---
