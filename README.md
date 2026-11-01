# PT Garda Integra Solusindo — Purchase Order & ERP System

Enterprise web-based Management Information System built with **Laravel 12** to centralize master data administration, vendor product catalogs, project tracking, and unified Purchase Order (PO) & Invoicing workflows for **PT Garda Integra Solusindo**.

---

## Key Features

- **Master Data Management:** Centralized administration for Customers, Vendors, Employees (`Pegawai`), Projects, and multi-vendor Product catalogs with auto-incrementing primary keys.
- **Unified Purchase Order & Invoicing:** Integrated transactional module combining Purchase Order creation, multi-item line details, and automated invoice generation within a single workflow.
- **Relational Data Integrity (Parent-Child Guards):** Strict foreign-key and application-level deletion constraints preventing orphaned records across dependent entities (e.g., active Customers in Projects, Vendors in Products, or Products referenced in Purchase Order details cannot be deleted while active).
- **Role-Based Access Control (RBAC):** Session-based authentication separating operational privileges between **Super Admin** (full CRUD and system administration) and **Staff** (Create, Read, and Update access across operational modules without destructive Delete permissions).

---

## Tech Stack

- **Framework:** Laravel 12 (Model-View-Controller Architecture)
- **Language:** PHP 8.2+
- **ORM & Database:** Eloquent ORM, MySQL / MariaDB, Database Migrations & Seeders
- **Frontend:** Blade Template Engine, Responsive CSS, JavaScript
- **Security:** Laravel Middleware, Form Request Validation, Bcrypt Password Hashing (`.env` configured)

---

## System Architecture & Engineering Scope

1. **Vendor-Scoped Product Modeling:** Products supplied by different external vendors (or internal production by PT Garda Integra Solusindo) are tracked as distinct catalog entities to maintain accurate procurement attribution.
2. **Referential Integrity Enforcement:** Enforces parent-child relationship checks prior to destructive operations across `customers`, `vendors`, `pegawai`, `projects`, `products`, and `purchase_orders`.
3. **Environment-Driven Configuration:** Database credentials, application keys, and initial seeder parameters are isolated within `.env` (excluded via `.gitignore`).

---

## Installation & Local Setup

```bash
# 1. Clone repository
git clone https://github.com/Yukomyy/garda-integra-erp.git
cd garda-integra-erp

# 2. Install PHP dependencies
composer install

# 3. Configure environment variables
cp .env.example .env
php artisan key:generate

# 4. Run database migrations and seeders
php artisan migrate --seed

# 5. Start local development server
php artisan serve
```

---

## System Screenshots

*(Drag & drop 2–3 application screenshots from your portfolio/CV here via the GitHub web editor)*

---

## Contributors

Developed as part of the Web-Based Programming (*Pemrograman Berbasis Web*) capstone project at **Politeknik STMI Jakarta**:
- **Fahmi Irfan** (1324085)
- Deni Nugraha (1324075)
- Kevin Chandra Syahrial (1324077)
- Septiandito Rizky Melonia (1324084)
