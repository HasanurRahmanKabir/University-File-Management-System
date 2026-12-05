# 🎓 University File Management System (UFMS)

A modern, role based **University File & Academic Management System** built with **Laravel 13**, **Bootstrap 5** and **MySQL / SQLite**. Designed for universities and academic institutions to streamline course material distribution, departmental organization, announcements and multi role administration across **Super Admin**, **Admin**, **Teacher** and **Student** portals.

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-MIT-10B981?style=for-the-badge)](LICENSE)

---

## 📑 Table of Contents

- [🌐 Live Demo & Credentials](#-live-demo--credentials)
- [✨ Key Features](#-key-features)
  - [🛡️ Super Admin & Admin Panel](#️-super-admin--admin-panel)
  - [👨‍🏫 Teacher Panel](#-teacher-panel)
  - [👨‍🎓 Student Panel](#-student-panel)
- [🛠️ Tech Stack](#️-tech-stack)
- [⚙️ Local Installation & Setup](#️-local-installation--setup)
- [🗄️ Database Models Overview](#️-database-models-overview)
- [🚀 Deployment Notes (Shared Hosting / InfinityFree)](#-deployment-notes-shared-hosting--infinityfree)
- [📁 Project Structure](#-project-structure)
- [🔒 Security & Validation](#-security--validation)
- [👤 Author](#-author)

---

## 🌐 Live Demo & Credentials

- **Live URL:** [https://university-fms.infinityfree.me/login](https://university-fms.infinityfree.me/login)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Super Admin** | `superadmin@gmail.com` | `12345678` |
| **Teacher** | `teacher@gmail.com` | `12345678` |
| **Student** | `student@gmail.com` | `12345678` |

---

## ✨ Key Features

### 🛡️ Super Admin & Admin Panel
- **Dashboard & Analytics:** Real time overview of students, teachers, courses and recent academic records.
- **User Management:** Full CRUD for **Students**, **Teachers** and **Admin Accounts** with profile image uploads, active/inactive status toggles and role based access control.
- **Academic Structure:** Manage **Departments**, **Semesters**, **Categories**, **Subcategories** and **Courses** with searchable multi select dropdowns (`TomSelect`).
- **Course File & Folder Management:** Organize course materials into nested folders, preview files and manage visibility.
- **University Announcements:** Publish notices, assignments and exam schedules across courses.
- **Quick Add (`+ Add`) Modals:** Create Departments, Semesters, Categories, Subcategories and Courses on the fly via AJAX without losing form progress (including nested Quick Add support).
- **System & Account Settings:** Customize branding (logos, favicons, dashboard titles, SEO metadata) and manage personal profile/password settings.

### 👨‍🏫 Teacher Panel
- **Teacher Dashboard:** Quick overview of assigned courses, uploaded materials and announcements.
- **My Course Info:** Create, edit and manage assigned courses, semesters and classifications.
- **Upload Materials & Folders:** Upload course materials (PDF, DOCX, PPTX, XLSX, ZIP, Images etc.) into structured folders with Quick Add Course support.
- **Course Announcements:** Post and update course specific notices, assignment deadlines and exam dates with file attachments.
- **Profile & Settings:** Update profile picture, contact information and password securely.

### 👨‍🎓 Student Panel
- **Student Dashboard:** Personalized academic overview.
- **Courses & Materials:** Browse enrolled courses, folders and download/preview lecture materials.
- **Class Notices:** View course announcements, assignment deadlines and exam schedules.
- **My Instructors:** View assigned teachers and their contact details.
- **Categories & Subcategories:** Explore organized academic resources.
- **Profile & Settings:** Manage personal details, profile photo and password.

---

## 🛠️ Tech Stack

- **Backend:** PHP 8.4+, Laravel 13.x
- **Frontend:** Blade Templates, Bootstrap 5.3, Vanilla JavaScript
- **UI Libraries:** FontAwesome 6.4, TomSelect 2.2, SweetAlert2
- **Database:** MySQL / SQLite

---

## ⚙️ Local Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd University-File-Management-System
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Configure environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your database credentials (`mysql` or `sqlite`).

4. **Run migrations & seeders:**
   ```bash
   php artisan migrate --seed
   ```

5. **Create storage symlink:**
   ```bash
   php artisan storage:link
   ```

6. **Start the development server:**
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000/login` in your browser.

---

## 🗄️ Database Models Overview

| Model | Purpose |
| :--- | :--- |
| `User` | Stores Super Admin, Admin, Teacher and Student accounts with role, department, semester and contact info |
| `Department` | Academic departments with unique short codes |
| `Semester` | Academic terms/semesters linked to departments |
| `Category` & `Subcategory` | Two-level classification for courses and materials |
| `Course` | Courses assigned to teachers, semesters, departments and classifications |
| `CourseFolder` & `CourseMaterial` | Nested folder hierarchy and uploaded lecture/resource files |
| `Announcement` | Notices, assignment deadlines and exam schedules with optional attachments |
| `Setting` & `ActivityLog` | Dynamic system branding/SEO settings and admin audit logs |

---

## 🚀 Deployment Notes (Shared Hosting / InfinityFree)

- Ensure `storage/framework/views`, `storage/framework/sessions` and `storage/framework/cache/data` directories exist and are writable.
- If using SQLite in production, ensure `database/database.sqlite` exists before running migrations.
- After uploading updated views or routes, clear caches via `php artisan optimize:clear` or the **Clear Cache** button in the Admin sidebar.

---

## 📁 Project Structure

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/        # Super Admin & Admin controllers (including QuickAddController)
│   │   │   ├── Teacher/      # Teacher portal controllers
│   │   │   └── Student/      # Student portal controllers
│   │   └── Middleware/       # Role-based middleware (IsAdmin, IsTeacher, IsStudent)
│   └── Models/               # Eloquent models (User, Course, CourseMaterial, Department, etc.)
├── public/css/               # Panel-specific responsive stylesheets (dashboard.css, teacher.css, student.css)
├── resources/views/
│   ├── admin/                # Admin & Super Admin Blade views + partials
│   ├── teacher/              # Teacher Blade views + partials
│   ├── student/              # Student Blade views
│   └── layouts/              # Master layouts (admin.blade.php, teacher.blade.php, student.blade.php)
└── routes/web.php            # Web routes grouped by role middleware
```

---

## 🔒 Security & Validation

- **Role Based Access Control (RBAC):** Dedicated middleware (`is_admin`, `is_teacher`, `is_student`) protecting every portal route.
- **Frontend & Backend Validation:**
  - Clear red `*` indicators on all required fields.
  - Real time phone number validation (`0-9`, `+`, `-`, `()`, spaces) with 5 second inline warnings.
  - File type & size validation with SweetAlert2 error popups before upload.
  - Global double submit button locking (`Saving...`, `Updating...`, `Uploading...`) to prevent duplicate submissions on slow networks.
- **Responsive & Accessible UI:** FOUC-free user scoped collapsible sidebars, centered scrollable modals and clean Bootstrap 5 focus handling.

## 👤 Author

**Hasanur Rahman Kabir**
- GitHub: [@HasanurRahmanKabir](https://github.com/HasanurRahmanKabir)
