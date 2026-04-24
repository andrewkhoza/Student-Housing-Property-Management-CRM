<div align="center">

# Indalo — Student Housing & Property Management CRM

Indalo is a full-featured, role-based CRM and portal system for **student housing providers** and **residence managers**. It covers the entire accommodation lifecycle — from online applications and document verification to digital lease signing, room allocation, maintenance tracking, and billing.

</div>

> ### 🚧 Project Status: Technical Proof-of-Concept (MVP)
> This repository serves as a deep-dive into **South African Fintech and Compliance logic**. While the UI and non-critical modules are in active development, the core "Heavy Lifting" logic—including the Luhn Algorithm for ID validation, Yoco payment orchestration, and digital lease workflows—is fully implemented and verifiable.

---

## Table of Contents

- [Features](#features)
- [Architecture](#architecture)
- [User Roles](#user-roles)
- [Database Schema](#database-schema)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Security](#security)
- [Key Dependencies](#key-dependencies)
- [Directory Structure](#directory-structure)
- [License](#license)

---

## Features

<details>
<summary><strong>Public Website</strong></summary>

- Property listings with photo galleries, amenities, and availability status
- SEO-friendly property detail pages with image lightboxes
- Public enquiry form with status tracking
- Content-managed pages: About, Rules, Amenities
- Anonymous or authenticated maintenance fault logging

</details>

<details>
<summary><strong>Student Portal</strong></summary>

- **Online Applications** — Yearly intake cycle with up to 3 residence preferences
- **Document Uploads** — Secure PDF/image uploads (ID, proof of funding, bursary letters) with verification status
- **Application Tracking** — `Pending` → `Under Review` → `Approved` / `Waitlist` / `Rejected`
- **Digital Lease Signing** — View and electronically sign lease agreements
- **Room Information** — Allocated room, unit cluster, and residence details
- **Maintenance Requests** — Log faults by category (Plumbing, Electrical, Furniture, Other) with priority levels
- **Support Tickets** — Raise tickets for lease, maintenance, or general enquiries
- **Profile Management** — SA ID / Passport validation with DOB cross-check

</details>

<details>
<summary><strong>Admin Portal (Super Admin)</strong></summary>

- Dashboard with occupancy, applications, and maintenance overview
- Full CRUD for properties, unit clusters, and individual rooms/beds
- Filterable application pipeline: Pending / Waitlist / Archive
- Student directory with search and CSV/XLSX export
- User administration — enable/disable accounts across all roles
- Lease management with export for NSFAS/bursary providers
- Centralized maintenance log
- Audit logs and system settings

</details>

<details>
<summary><strong>Manager Portal (Residence Manager)</strong></summary>

- Assigned residence dashboard
- Resident management and room availability with assignment workflows
- Enquiry management (pending and resolved)
- Maintenance task coordination

</details>

<details>
<summary><strong>Communications & Integrations</strong></summary>

- Automated emails — signup, password reset, application updates, lease notifications
- Twilio SMS notifications
- Yoco payment gateway for rent and deposits
- Google Maps residence location display
- reCAPTCHA bot protection on public forms
- QR code generation for documents and verification
- Digital signature pad for lease agreements

</details>

<details>
<summary><strong>Exports & Documents</strong></summary>

- CSV exports — student directories, applications, unit lists, audit logs
- PDF generation — lease agreements, quotes, and reports (mPDF)
- XLSX export for bulk data

</details>

---

## Architecture

Indalo follows the **Yii2 Advanced Application Template** with three tiers:

```
common/       → Shared config, models, and mail layouts
frontend/     → Public website + Student portal + Admin & Manager dashboards
backend/      → Reserved for future API or admin split
console/      → CLI commands, migrations, and cron jobs
```

---

## User Roles

| Role        | ID   | Description                                       |
| ----------- | ---- | ------------------------------------------------- |
| **Admin**   | `10` | Super administrator — full system access          |
| **Manager** | `20` | Residence manager — assigned property access only |
| **Student** | `30` | Applicant / tenant — self-service portal          |

Access is enforced via Yii2 `AccessControl` with a custom `AccessRule` component, session timeout management, and IDOR protection per user.

---

## Database Schema

| Table             | Purpose                                                               |
| ----------------- | --------------------------------------------------------------------- |
| `user`            | Core auth — email, password hash, role, status                        |
| `user_info`       | Extended profile for admins and managers                              |
| `student_info`    | Student profile — ID number, institution, funding source, next of kin |
| `property`        | Residence listings with address, images, slugs                        |
| `property_images` | Gallery images per property                                           |
| `unit_cluster`    | Building clusters within a residence                                  |
| `rooms`           | Individual rooms/beds with occupancy and pricing                      |
| `applications`    | Student housing applications per academic year                        |
| `documents`       | Uploaded documents with type and verification status                  |
| `maintenance`     | Fault reports with category and priority                              |
| `ticket`          | Support tickets — lease, maintenance, general                         |
| `enquiries`       | Public contact/enquiry submissions                                    |
| `sys_settings`    | System config — session timeout, intake year, etc.                    |
| `email_text`      | Email template management                                             |

---

## Requirements

- PHP >= 8.0 with PDO (PDO_MySQL)
- MySQL / MariaDB
- Composer
- Apache or Nginx with `mod_rewrite` / equivalent
- SMTP credentials or a mail server
- (Optional) Twilio account for SMS, Yoco account for payments

---

## Installation

### 1. Clone and install dependencies

```bash
git clone <repository-url> indalo
cd indalo
composer install
```

### 2. Initialise the environment

```bash
php init        # Linux / macOS
init.bat        # Windows
```

Select `Development` or `Production` as appropriate.

### 3. Configure the database

Create a new database (e.g., `indalo_crm`), then update `common/config/main-local.php`:

```php
'db' => [
    'class'    => 'yii\db\Connection',
    'dsn'      => 'mysql:host=localhost;dbname=indalo_crm',
    'username' => 'root',
    'password' => 'your_password',
    'charset'  => 'utf8mb4',
],
```

Run migrations:

```bash
php yii migrate
```

### 4. Configure web server document roots

| App      | Document Root   | URL                         |
| -------- | --------------- | --------------------------- |
| Frontend | `frontend/web/` | `http://localhost/`         |
| Backend  | `backend/web/`  | `http://backend.localhost/` |

Ensure these directories are writable by the web server:

```
frontend/runtime/
frontend/web/uploads/
backend/runtime/
console/runtime/
```

> **Tip:** Use `775` with the correct ownership in production — avoid `777`.

### 5. Create the first admin user

Use the signup page or insert directly into the `user` table with `role = 10` and `status = 10`.

---

## Configuration

### Email (SMTP)

In `common/config/main-local.php` or `frontend/config/params-local.php`:

```php
'mailer' => [
    'class'     => 'yii\symfonymailer\Mailer',
    'transport' => [
        'scheme'   => 'smtp',
        'host'     => 'smtp.gmail.com',
        'username' => 'your-email@gmail.com',
        'password' => 'your-app-password',
        'port'     => 587,
    ],
],
```

### Google reCAPTCHA

In `frontend/config/params.php`:

```php
'recaptcha_site_key'   => 'your-site-key',
'recaptcha_secret_key' => 'your-secret-key',
```

### Yoco Payments

Configure API keys via **System Settings** in the admin panel or in `params-local.php`.

### Session Timeout

Configurable by an Admin in **System Settings** → Inactive Session Timeout.

### Cron Jobs

Automated tasks in `console/controllers/`:

```bash
php yii cron/birthdays        # Birthday notifications
php yii cron/booking-confirm  # Booking confirmations
```

> **Note:** Some console commands reference legacy modules and may need updating for your deployment.

---

## Security

| Measure                   | Implementation                                         |
| ------------------------- | ------------------------------------------------------ |
| Role-Based Access Control | `AccessControl` behaviors + custom `AccessRule`        |
| IDOR Prevention           | Students can only access their own data                |
| Session Timeout           | Configurable inactivity expiry                         |
| File Upload Safety        | Randomized filenames; no executable extensions allowed |
| CSRF Protection           | Enabled on all state-changing forms                    |
| Input Validation          | SA ID Luhn checksum + Passport format validation       |
| Password Security         | Bcrypt hashing + secure reset tokens                   |
| SQL Injection Prevention  | Parameterized queries via ActiveRecord                 |

---

## Key Dependencies

| Package                                  | Purpose                   |
| ---------------------------------------- | ------------------------- |
| `yiisoft/yii2`                           | Core framework            |
| `yiisoft/yii2-bootstrap4` / `bootstrap5` | UI components             |
| `kartik-v/yii2-widgets`                  | Advanced form widgets     |
| `kartik-v/yii2-grid` / `yii2-export`     | Data grids and exports    |
| `kartik-v/yii2-mpdf`                     | PDF generation            |
| `wbraganca/yii2-dynamicform`             | Dynamic multi-row forms   |
| `himiklab/yii2-recaptcha-widget`         | Google reCAPTCHA          |
| `yurkinx/yii2-image`                     | Image manipulation        |
| `2amigos/yii2-tinymce-widget`            | Rich text editor          |
| `inquid/yii2-signature`                  | Digital signature capture |
| `2amigos/2fa-library`                    | Two-factor authentication |
| `yoco/yoco-php`                          | Payment processing        |
| `2amigos/yii2-twilio-component`          | SMS notifications         |
| `symfony/google-mailer`                  | Gmail SMTP transport      |
| `mk-j/php_xlsxwriter`                    | Excel exports             |

---

## Directory Structure

```
├── common/
│   ├── config/           # Shared configurations
│   ├── mail/             # Email view templates
│   └── models/           # User, LoginForm, ControlAccess
│
├── frontend/
│   ├── assets/           # AppAsset bundles
│   ├── config/           # Frontend app config
│   ├── controllers/      # Site, Admin, Manager, Student, Applications, etc.
│   ├── models/           # Property, Student, Applications, Documents, etc.
│   ├── views/            # Role-based view files
│   ├── web/              # Public entry point (index.php, uploads/)
│   └── widgets/          # Custom widgets
│
├── backend/
│   ├── controllers/      # Backend site controller
│   └── web/              # Backend entry point
│
├── console/
│   ├── controllers/      # CronController, ReminderController
│   ├── migrations/       # Database migrations
│   └── models/           # Console-specific models
│
└── environments/         # Dev / prod environment configs
```

---

## License

Licensed under the **BSD-3-Clause License**. See [LICENSE.md](LICENSE.md) for details.

---

## Support

For issues, feature requests, or deployment assistance, open an issue in the repository or contact the development team.
