# RecruiterHub — Recruiter Contact Management System

RecruiterHub is a personal job-search CRM built with **Laravel 10**, **Blade**, **Plain CSS**, and **MySQL**. It helps job seekers track recruiters, their companies, every conversation/interview, follow-up freshness, and which hiring source generates the most interviews.

---

## Tech Stack
- **Backend:** PHP 8.1+, Laravel 10 (MVC, Eloquent ORM, SoftDeletes, Manual Auth)
- **Frontend:** HTML5, Blade Templates, Custom CSS (`public/css/style.css` — zero frameworks, zero JavaScript)
- **Database:** MySQL (`recruiterhub`)

---

## Key Modules
1. **Authentication:** Manual Register, Login, and POST Logout using `Auth` facade and `auth`/`guest` middleware. Each user sees only their own data.
2. **Companies:** Add, Card Grid List, Detail View (with recruiters), Edit, and Soft Delete confirmation.
3. **Recruiters:** Add (pure CSS radio chips), Search (by recruiter or company), Status Tabs, Source & Freshness Filters, Pagination, Detail Profile, Edit, and Soft Delete.
4. **Interactions:** Log Call, Email, Message, Meeting, or Interview (`?recruiter=ID` support), Type Filter Tabs, Month-grouped Timeline, Edit, and Soft Delete.
5. **Freshness Indicator (Dynamic):** Calculated from the latest non-deleted interaction date:
   - `0–7 days`: **Recently Contacted** (Green)
   - `8–30 days`: **Needs Follow-up** (Amber)
   - `>30 days` or no interaction: **Inactive** (Grey)
6. **Dashboard:** Live stat cards, pure CSS status bars, stacked freshness bar, and prioritized Follow-up Today list with direct `Log` links.
7. **Trash Recovery:** Dedicated 3-tab Trash (`Recruiters`, `Companies`, `Interactions`) with `Restore` and `Delete forever`.
8. **Source Effectiveness Report:** Calculates reply rate and interviews per source, highlights the Best Source, draws dual-tone CSS funnel bars, and flags sources with `< 3` contacts as `Low data`.

---

## Local Setup Instructions

```bash
# 1. Clone repository
git clone https://github.com/YashParmar88/Recruiter-Contact-7099.git
cd Recruiter-Contact-7099

# 2. Install PHP dependencies
composer install

# 3. Configure environment
cp .env.example .env
php artisan key:generate
# Set DB_DATABASE=recruiterhub, DB_USERNAME=root, SESSION_DRIVER=file in .env

# 4. Run migrations & optional demo seeder
php artisan migrate
php artisan db:seed

# 5. Start server
php artisan serve
```

### Demo Account (after `php artisan db:seed`)
- **Email:** `yash@example.com`
- **Password:** `password123`

### Run Automated Tests
```bash
php artisan test
```