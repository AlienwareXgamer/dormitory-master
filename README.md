# Leticia Dormitory — Dormitory Management System

**Location:** `#107, Lot 239A S. Artiaga St., Brgy. 33-D, Davao City`  
**Stack:** Laravel 8.75, PHP 8.2, SQLite / MySQL, Tailwind CSS, Blade

---

## Branch Documentation

| Branch | Purpose & Contents |
|---|---|
| `legacy-original` | Preserves the untouched original files from 3–4 years ago as a historical baseline. |
| `Project-Revival-Phase-1` | Foundation, `bootstrap/`, `app/Providers/`, `.env.example`, database migrations (including RBAC/MFA, split audit logs, enterprise schema, and immutability triggers), models, seeders, and `config/auth.php`. |
| `Project-Revival-Phase-2` | Backend controllers, `SecurityHeaders` & `RoleMiddleware`, `BillingService` (centavo math & Leticia SOA), `AuditService` (RA 10173), scheduled Artisan commands, and role-isolated `routes/web.php` & `routes/api.php`. |
| `Project-Revival-Phase-3` | Modern Tailwind UI, Dark Mode (`localStorage` + toggle), ambient gradient & animations, Leticia Dormitory Statement of Account (SOA), Resident Portal, and role-isolated navigation. |
| `Project-Revival-Phase-4` | Automated PHPUnit tests (`RbacAndBolaTest`, `BillingIntegrityTest`), `scripts/backup-db.ps1`, view cache cleanup, and updated `README.md`. |
| `main` | Latest production-ready branch containing all completed phases. |

---

## Features by Role

- **Admin (`role: admin`)**: Full access to Dashboard KPIs, Rooms & Tenants, Pending Bills, Billing & Ledger (SOA generation, QR Ph / GCash proof approval queue, CSV export), Payments, Contracts (upload & approval), Leave Requests, Service Requests, Announcements, Room Inventory, Visitor Log, Archived Tenants, and **RA 10173 Audit Logs**.
- **Staff (`role: staff`)**: Operational access to Dashboard, Rooms, Billing, Payments, and Service Requests (Audit Logs restricted to Admin).
- **Resident (`tenant` guard)**: Unified Resident Portal (`/tenant/portal`) with itemized Leticia Dormitory SOA, printable/PDF SOA, payment proof upload, maintenance requests, amenity booking, self-service Visitor Log, and Announcement notifications with **Mark all as read**.
- **Guest**: Public landing page and Room Reservations (`/roomeds`) with real-time availability synced to occupied rooms.

---

## Setup & Running Locally

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed --force
php artisan storage:link
php artisan serve
```

Open **http://127.0.0.1:8000**.

### Seeded Accounts
- **Admin:** `admin@dormitory.com` / `password` (`/admin/login`)
- **Staff:** `staff@dormitory.com` / `password` (`/admin/login`)
- **Resident:** `tenant@dormitory.com` / `password` (`/tenant/login`)

### Testing & Backups
```powershell
php artisan test
.\scripts\backup-db.ps1
```
