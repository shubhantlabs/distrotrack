# 🚚 Logistics Management System

**By Shubhant Labs** · Maintained by [Shubhant Labs](https://shubhantlabs.github.io)

A Laravel REST API for managing goods distribution operations — trucks, vehicle fleets, drivers, clients, cities and distribution orders, with Excel import/export, PDF generation and email notifications.

## 🖥️ Dashboard

Open `/` after `php artisan serve` — a complete dashboard for distribution
orders, drivers, truck fleet and clients (status updates + new orders).
Live demo: https://shubhantlabs.github.io/demo/logistics/

## ✨ Features

- 🚛 **Fleet management** — truck categories and vehicle fleet records
- 👨‍✈️ **Driver management** — drivers mapped to vehicles
- 🏢 **Clients & cities** — customer and location masters
- 📦 **Distribution orders** — distribution headers + lines, types and status tracking
- 👥 **Users & roles** — role-based users with Sanctum token authentication (login/logout)
- 📊 **Excel import/export** — bulk distribution data via Maatwebsite Excel
- 🧾 **PDF generation** — distribution documents via DomPDF
- ✉️ **Email** — registration mail notifications

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 7.3 / 8.0, Laravel 8 |
| Auth | Laravel Sanctum |
| Database | MySQL (Eloquent ORM, migrations) |
| Excel | Maatwebsite Excel |
| PDF | Barryvdh Laravel DomPDF |

## 📁 Project Structure

```
app/
  Http/Controllers/   ← API controllers (truck, driver, client, distribution…)
  Models/             ← Eloquent models
  Exports/ Imports/   ← Excel export & import
  Mail/               ← registration email
routes/
  api.php             ← all API endpoints
  web.php             ← web routes
database/
  migrations/         ← database tables
  seeders/ factories/
resources/views/      ← Blade templates (welcome, PDF, mail)
config/               ← Laravel configuration
public/               ← entry point (index.php)
tests/                ← PHPUnit tests
```

Every file keeps its original name and folder — nothing is merged into one file.

## 🚀 Setup

```bash
git clone https://github.com/shubhantlabs/logistics-management-system.git
cd logistics-management-system
composer install
cp .env.example .env
php artisan key:generate
# set your database credentials in .env
php artisan migrate
php artisan serve
```

> The `vendor/` folder is not committed — `composer install` recreates it.
> Never commit your real `.env` file; only `.env.example` belongs in Git.

## 🔌 API Endpoints

Base URL: `/api`

| Resource | Endpoint |
|---|---|
| Login / Logout | `POST /login`, `POST /logout` |
| Truck categories | `/truckcategory` |
| Vehicle fleet | `/vehiclefleet` |
| Drivers | `/driver` |
| Driver–vehicle mapping | `/mapping` |
| Clients | `/clients` |
| Cities | `/city` |
| Distribution types | `/distribution` |
| Distribution headers | `/distribution_header` |
| Distribution lines | `/distribution_lines` |
| Distribution status | `/statusdistribution` |
| Users & roles | `/user`, `/role` |
| Excel export / import | `GET /export`, `POST /import` |

Each resource supports the standard REST actions (list, create, view, update, delete).

---

Built by **Shubhant Labs** · Part of the [Shubhant Labs](https://github.com/shubhantlabs) portfolio.
