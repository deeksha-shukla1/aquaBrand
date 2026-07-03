# AquaBrand – Bottled Water Manufacturing & Order Management System

MCA Final Year Major Project | Chandigarh University | 23ONMCR-753

## Tech Stack
- **Backend:** PHP 8.1+, Laravel 10
- **Frontend:** Bootstrap 5, Chart.js
- **Database:** MySQL
- **PDF:** barryvdh/laravel-dompdf

## Setup Instructions

### Step 1 – Requirements
- PHP >= 8.1
- Composer
- MySQL
- XAMPP / WAMP (recommended for local dev)

### Step 2 – Install Dependencies
```bash
composer install
```

### Step 3 – Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```
DB_DATABASE=aquabrand
DB_USERNAME=root
DB_PASSWORD=
```

### Step 4 – Database Setup
Create database `aquabrand` in MySQL/phpMyAdmin, then:
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### Step 5 – Run
```bash
php artisan serve
```
Open: http://localhost:8000

## Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Administrator | admin@aquabrand.com | Admin@123 |
| Sales Executive | sales@aquabrand.com | Sales@123 |
| Accounts Executive | accounts@aquabrand.com | Accounts@123 |

## Modules
1. Authentication (Login, Logout, Change Password)
2. User Management (Admin only)
3. Customer Management (CRUD + Order/Payment History)
4. Product Management (Standard & Custom)
5. Label Type Management
6. Label Design Management (Upload JPG/PNG/PDF)
7. Order Management (with auto Invoice generation)
8. Payment Management
9. Invoice (View, PDF Download, Print)
10. Dashboard (Stats + Charts)
11. Reports (Customer, Order, Payment, Outstanding, Revenue)

## Business Flow
Customer → Order → Invoice (auto) → Payments → Order Closed

## Project Structure
```
app/
  Http/Controllers/   - All controllers
  Models/             - Eloquent models
  Http/Middleware/    - Auth & Role middleware
database/
  migrations/         - All table migrations
  seeders/            - Default data seeder
resources/views/      - Blade templates
routes/web.php        - All web routes
```
