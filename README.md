# Pusat Kesihatan UiTM — e-Doctor Health Portal

> Online student health consultation, mental wellness counseling, quit smoking & vape support, campus health CMS, and medicine stock tracking portal built for **IMS566 — Advanced Web Design Development and Content Management**.

---

## About This Project

Every day during the semester, UiTM students visiting **Pusat Kesihatan UiTM** for minor illnesses (fever, flu, gastric pain, sore throat, migraine), stress counseling, or quit smoking/vape support have to queue physically and fill out paper registration slips.

This web application digitizes that clinic workflow into one centralized, responsive portal so students can:
1. Check **live clinic operating status** (synced to Malaysia Time — `Asia/Kuala_Lumpur`, including semester vs. semester break and Friday split hours).
2. Read **Health Infographics & Clinic Memos** before requesting care.
3. Submit separated **online consultation forms** (Doctor, Stress Consultant, or Quit Smoking & Vape).
4. Wait and communicate inside a **Virtual Waiting Room** (chat & optional video meeting link).
5. Receive an official, doctor-reviewed **Consultation, Prescription & MC Slip** ready to print or export as PDF — while the clinic tracks relational **medicine inventory** in real time.

Instead of cramming every request into one generic form, each clinic service has its own tailored form, role-scoped staff queue, and clear workflow from **triage → chat → clinical assessment → e-Prescription & MC slip**.

---

## Core Workflow

```text
[ Student ]
   └─► Register / First-Time Login Activation ─► Browse Infographics & Live Clinic Hours
         └─► Choose 1 of 3 Forms (Doctor / Stress / Quit Smoking & Vape)
               └─► Virtual Waiting Room (Chat & Edit/Cancel while Waiting)
                     │
[ Medical Staff / Counselor / Quit Officer ] ◄┘
   └─► Duty Panel KPI ─► Accept & Assess Case ─► Auto-fill Rx from Medicines DB
         └─► Issue Notes, MC Eligibility & Pickup Status ─► Export Case Report (PDF)
               │
[ Official Slip ] ◄┘
   └─► Printable View / DomPDF Download ─► Pharmacy Medicine Pickup at Pusat Kesihatan UiTM

[ Clinic Admin ]
   └─► Clinic Overview KPI, Users & Roles CRUD, Full CMS & Categories CRUD, Urgent Notice Banner
```

---

## Features by User Role

### Public / Guest Visitors
- **Auto-Sliding Health Infographic Carousel** on the homepage (`5.5s` smooth continuous slide — does **not** pause or reset on cursor hover, and displays **no** countdown timer/progress bar).
- **Urgent Clinic Notice Strip** displayed automatically below the navbar whenever an urgent memo is within its effective and expiry dates.
- **Live Operating Hours Indicator** showing `Open Now` or `Closed Now` based on Pusat Kesihatan UiTM Medical Clinic schedule (Monday–Thursday, Friday split session, weekend closed).
- **Full Services & Schedule Page** detailing Medical Clinic, Dental, and Ramadan operating hours.
- **Announcements Directory** with category/type tabs (`All`, `Infographics`, `Clinic Memos`) and full article reading view.

### Student (`role: student`)
- **Authentication:** Portal Login (with Show/Hide Password & Remember Me), Student Self-Registration, **2-Step First-Time Login Account Activation**, **Forgot Password / Reset Flow**, Edit Profile & Change Password.
- **3 Separated Online Consultation Forms (Create):**
  - *Doctor Consultation* (`/consult/doctor`) — common illnesses, duration in days, prior medication, symptoms, chat/video mode.
  - *Stress Consultant* (`/consult/stress`) — confidential counseling form with `1–10` stress severity slider.
  - *Quit Smoking & Vape Plan* (`/consult/quit`) — habit details, readiness level slider, and target quit date.
- **My Consultations CRUD:** Search/filter records (`All` / status filters), view full case details (**Read One**), edit pending requests (**Update**), and cancel/delete waiting cases (**Delete** with confirmation prompt).
- **Virtual Waiting Room:** Built-in message thread between student and assigned staff member, plus video session link support when provided.
- **Official Consultation Slip & PDF Export:** Clean printable slip (`window.print()`) and server-generated **PDF download** powered by DomPDF.

### Medical Staff (`doctor`, `counselor`, `quit_consultant`)
- **Role-Scoped Duty Panel:** 4 live KPI cards (`Waiting`, `In Progress`, `Completed`, `MC Issued`), low-stock medicine warning badge, status/search filter, and **Staff Case Report PDF Export**.
- **Clinical Assessment Workflow:** Accept case, update status (`Waiting` → `Accepted` → `In Progress` → `Completed`), record doctor/counselor notes, add video meeting link, decide MC eligibility & days, and set pharmacy pickup status.
- **Relational Prescription Builder:** Select from active clinic medicines (`medicines` table linked via `medicine_id`) to **auto-fill default dosage, frequency, duration**, and display available stock live.
- **Medicines Inventory CRUD:** Add, edit, search/filter by category, toggle Active/Inactive status, delete items, and monitor low-stock alerts (`<= 10` left).
- **Content Manager (Ownership Rule):** Create, edit, and delete their **own** health infographics.

### Clinic Administrator (`role: admin`)
- **Admin Overview Panel:** Clinic-wide KPI metrics across all services plus **Clinic PDF Report Export**.
- **Users & Roles Management (CRUD):** Create, edit, assign roles (`student`, `doctor`, `counselor`, `quit_consultant`, `admin`), and remove accounts (with self-delete protection).
- **Full Content Management System (CMS):** Manage all Health Infographics and Clinic Memos across staff, upload poster images to `public/images/`, schedule `effective_date` / `expiry_date`, and toggle the homepage **Urgent Notice** banner.
- **Content Categories CRUD:** Create, update, and delete normalized announcement categories (`content_categories`).
- **Medicines Inventory Oversight:** Full access to add, update, and monitor clinic stock.

---

## Tech Stack & Tools Used

| Layer / Category | Technology / Tool | Role in This Project |
| :--- | :--- | :--- |
| **Back-End Language** | PHP 8.3+ | Required uniformly by IMS566 guidelines |
| **Web Framework** | Laravel (MVC Architecture) | Routing, Controllers, Middleware, Eloquent ORM, Migrations, Seeders, Validation & CSRF |
| **Database** | MySQL (via Laragon / HeidiSQL) | 3NF relational storage for users, consultations, chat messages, medicines, prescriptions & CMS |
| **Templating Engine** | Blade (`resources/views`) | Reusable layouts (`app.blade.php`), role-aware menus, pagination & clean UI components |
| **Front-End / CSS** | Bootstrap 5.3.3 + Bootstrap Icons 1.11.3 + Custom CSS (`style.css`) | Responsive desktop & mobile layout themed in UiTM Purple (`#4B1F6F`), Gold (`#F5B800`), and soft neutral cards |
| **Client-Side Scripting** | Vanilla JavaScript (`public/js/main.js`) | Password visibility toggle, live slider badge, auto-fill medicine dosage, delete confirmations, chat auto-scroll & non-pausing carousel setup |
| **PDF Export Engine** | `barryvdh/laravel-dompdf` (DomPDF) | Generates official Consultation/MC PDF slips and KPI Case Reports (with browser Print fallback) |
| **Date & Timezone** | Carbon (`Asia/Kuala_Lumpur`) | Accurate live clinic Open/Closed status matching Pusat Kesihatan UiTM hours |
| **Local Dev Environment** | Laragon (Apache, MySQL, Composer, Terminal) | Local PHP 8.3+ server and database hosting |
| **Editor & Testing** | Visual Studio Code & Google Chrome | Code development, debugging, and uniform browser verification |
| **Version Control** | Git & GitHub | Team collaboration, branches, commits & source submission |

---

## Database Schema Overview (3NF Relational Structure)

| Table | Purpose | Key Relationships (PK / FK) |
| :--- | :--- | :--- |
| `users` | Accounts for students, medical staff, and admins (`uitm_id`, `role`, `is_first_login`) | PK: `id` (unique `uitm_id`, `email`) |
| `password_reset_tokens` | Temporary tokens for Forgot Password resets | PK: `email` |
| `sessions` | Laravel database session management | PK: `id`, nullable `user_id` |
| `content_categories` | Normalized announcement categories | PK: `id` (unique `slug`) |
| `announcements` | Health infographics & clinic memos with urgent flag & schedule dates | FK: `category_id` → `content_categories`, `author_id` → `users` |
| `medicines` | Clinic medicine catalog with default dosage, frequency, duration & stock qty | PK: `id` (unique `medicine_code`) |
| `consultations` | Unified consultation requests across Doctor, Stress & Quit Smoking services | FK: `student_id` → `users` (cascade), `doctor_id` → `users` (null) |
| `consultation_messages` | Waiting room & live consultation chat messages | FK: `consultation_id` → `consultations` (cascade), `sender_id` → `users` (null) |
| `prescriptions` | Medicine items prescribed per consultation | FK: `consultation_id` → `consultations` (cascade), `medicine_id` → `medicines` (null) |

*(Pre-seeded demo data includes **8 users**, **6 content categories**, **16 basic clinic medicines**, **7 health infographics + 3 clinic memos**, and **4 sample consultation cases**.)*

---

## Installation & Local Setup (Laragon)

> **Upgrading from the older 43-file version?**
> Only delete the old unused helper file `app/Support/PortalHelper.php` if it still exists in your project folder. **Do NOT delete** any files inside `database/migrations/` — simply copy and replace the updated files.

1. **Prepare your Laravel project folder**
   Copy the folders `app`, `database`, `public`, `resources`, and `routes` from this package into your Laravel project directory (e.g., `C:\laragon\www\uitm-edoctor-laravel\`). Choose **Replace the files in the destination** when prompted.
2. **Optional images**
   Place your `.jpg` / `.png` files inside `public/images/` (see `public/images/README_IMAGES.txt`). Missing images automatically fall back to clean styled banners and icons.
3. **Create a MySQL database & update `.env`**
   Start **Laragon**, open **HeidiSQL**, create an empty database (e.g., `uitm_edoctor_db` with `utf8mb4_unicode_ci`), then configure `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=uitm_edoctor_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Run migrations & seed demo data** *(use **Laragon Terminal**)*
   ```bash
   cd C:\laragon\www\uitm-edoctor-laravel
   php artisan migrate:fresh --seed
   ```
5. **Install DomPDF for server-side PDF export (recommended)**
   ```bash
   composer require barryvdh/laravel-dompdf
   ```
6. **Start the development server**
   ```bash
   php artisan serve
   ```
7. **Open in Google Chrome:** `http://127.0.0.1:8000`

*(If cloning a full GitHub repository on a new PC, run `composer install`, copy `.env.example` to `.env`, run `php artisan key:generate`, then steps 3–7 above.)*

---

## Demo Accounts (Seeded via `DatabaseSeeder.php`)

| Role | Name | UiTM ID | Password | Notes |
| :--- | :--- | :--- | :--- | :--- |
| Student | Ahmad Daniel Bin Rosli | `2024102030` | `uitm1234` | Activated account |
| Student | Nurul Izzah Binti Azman | `2024304050` | `uitm1234` | Activated account |
| Student | Muhammad Hafiz Bin Razak | `2024506070` | `temp1234` | Marked for **First-Time Login** activation |
| Student | Tan Wei Ming | `2024708090` | `uitm1234` | Activated account |
| Medical Doctor | Dr. Aina Sofea Binti Hassan | `DR1001` | `uitm1234` | Doctor Duty Panel & Medicines |
| Stress Counselor | Encik Amirul Hakim Bin Yusof | `CS2001` | `uitm1234` | Stress Duty Panel |
| Quit Smoking Officer | Puan Farah Nabila Binti Ismail | `QS3001` | `uitm1234` | Quit Smoking & Vape Duty Panel |
| Clinic Admin | Encik Razif Bin Kamal | `AD9001` | `uitm1234` | Admin Panel, Users & Full CMS |

> *Security note:* Remove or change demo passwords before deploying publicly. This seeded data is strictly for IMS566 localhost testing and presentation.

---

## Project Structure (Key Folders)

```text
uitm-edoctor-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Admin, Announcement, Auth, Cms, Consultation, DoctorPanel, Home, Medicine
│   │   └── Middleware/       # EnsureAdmin, EnsureStaff, EnsureStaffOrAdmin, EnsureStudent
│   └── Models/               # User, Announcement, ContentCategory, Medicine, Consultation, ConsultationMessage, Prescription
├── database/
│   ├── migrations/           # 7 schema files (users, categories, announcements, medicines, consultations, messages, prescriptions)
│   └── seeders/              # DatabaseSeeder.php (demo accounts, 16 medicines, 10 posts, 4 cases)
├── public/
│   ├── css/style.css         # UiTM Purple & Gold custom theme
│   ├── js/main.js            # UI helpers & continuous non-pausing hero carousel
│   └── images/               # Optional clinic photos & README_IMAGES.txt
├── resources/views/          # Blade templates (layouts, auth, consultations, doctor, admin, cms, medicines, announcements)
├── routes/web.php            # Complete web routing with role middleware groups
└── README.md
```

---

## Course & Team Information (IMS566 — Session 20264)

- **Course:** IMS566 — Advanced Web Design Development and Content Management
- **Institution:** Universiti Teknologi MARA (UiTM)
- **System Name:** Pusat Kesihatan UiTM — e-Doctor Health Portal
- **Repository:** `[Paste your GitHub Repository Link Here]`

| Member Name | Role | Key Modules |
| :--- | :--- | :--- |
| Luqman *(Project Manager)* | Backend, Database & Git Lead | Migrations, Models, Seeders, Routes, Middleware & Repo Management |
| Syahin | Authentication & Student CRUD Lead | Auth flows, 3 Consultation forms, Search/Filter & Records CRUD |
| Hafiz | Staff Panel, Chat & PDF Lead | Duty Panel KPI, Waiting Room chat, Rx builder & DomPDF Export |
| Acap | UI/UX, CMS & Documentation Lead | Bootstrap theme, Hero carousel, Announcements CMS & User Manual |

*(Update member Student IDs, GitHub link, and final division of work to match your group's submission before pushing.)*

---

## License & Disclaimer

Developed solely for academic coursework under **IMS566 — Universiti Teknologi MARA (UiTM)**. All demo names, consultation records, medicine stock quantities, and clinic memos seeded inside `DatabaseSeeder.php` are fictional sample data for system demonstration purposes.
