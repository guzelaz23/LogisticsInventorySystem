# ZAP Express — Logistics Inventory Management System

> An enterprise-grade Inventory & Warehouse Management System built for logistics companies. Designed to manage operational inventory and company assets across multiple branches — inspired by real courier systems like JNE, J&T, and SiCepat.

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=flat&logo=laravel&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-3.x-F59E0B?style=flat)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-15+-336791?style=flat&logo=postgresql&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=flat&logo=php&logoColor=white)

---

## Overview

ZAP Express Inventory System is a full-featured internal inventory management platform that allows logistics companies to:

- Track and manage inventory items across **9 branches**
- Record **stock in** (procurement) and **stock out** (distribution) transactions
- Monitor **low stock** and **out of stock** alerts in real-time
- Analyze inventory performance through an **executive dashboard**
- Export reports to **PDF**, **Excel**, and **CSV**

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend Framework | Laravel 10 |
| Admin Panel | Filament v3 |
| Database | PostgreSQL |
| Frontend Styling | Tailwind CSS (via Filament) |
| Charts | Chart.js (via Filament ChartWidget) |
| Excel Export | Maatwebsite Laravel Excel |
| PDF Export | Barryvdh DomPDF |
| Language | PHP 8.1+ |

---

## Features

### Executive Dashboard
- **Inventory Health Banner** — real-time health status (Excellent / Good / Warning / Critical) with availability rate
- **7 KPI Cards** — Active Items, Total Stock, Inventory Value, Low Stock, Out of Stock, Stock In This Month, Stock Out This Month
- **Inventory Value by Category** — doughnut chart with business groupings
- **Monthly Stock Movement** — 12-month line chart (Stock In vs Stock Out)
- **Top 10 Most Consumed Items** — horizontal bar chart
- **Top 5 Branches by Usage** — horizontal bar chart
- **Business Intelligence** — Inventory Turnover ratio, Fast-Moving Items, Slow-Moving Items
- **Low Stock Alert Table** — real-time items at or below minimum stock
- **Recent Stock In** — latest 5 transactions with item and supplier info

### Modules

#### Master Data
| Module | Description |
|--------|-------------|
| Categories | Manage item categories with code and status |
| Items | Full inventory SKU management with pricing and stock tracking |
| Suppliers | Supplier directory with contact information |
| Branches | Branch/location management across cities |

#### Transactions
| Module | Description |
|--------|-------------|
| Stock In | Record incoming inventory with supplier and quantity |
| Stock Out | Record outgoing inventory to branches with requester info |

#### Reports
| Report | Formats |
|--------|---------|
| Inventory Summary | PDF, Excel, CSV |
| Stock Movement | Excel (2-sheet: Stock In + Stock Out) |
| Low Stock Report | PDF, Excel, CSV |

### Data Scale
- 50 item categories
- 500 inventory SKUs
- 30 suppliers
- 9 branches (Jakarta, Bandung, Semarang, Surabaya, Yogyakarta, Medan, Makassar, Balikpapan, Balikpapan)
- 5,000 stock in transactions (18-month history)
- 4,000 stock out transactions (18-month history)

---

## Requirements

- PHP >= 8.1
- Composer
- PostgreSQL >= 13
- Node.js >= 16 (for asset compilation if needed)
- PHP extensions: `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`

---

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/guzelaz23/LogisticsInventorySystem.git
cd LogisticsInventorySystem
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create environment file

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure the database

Open `.env` and update the database settings:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=inventory_ga
DB_USERNAME=postgres
DB_PASSWORD=your_password_here
```

### 5. Enable PHP PostgreSQL extension

On **Windows (Laragon/XAMPP)**, open your `php.ini` file and uncomment:
```ini
extension=pdo_pgsql
extension=pgsql
```

On **Linux/macOS**:
```bash
sudo apt install php8.1-pgsql   # Ubuntu/Debian
# or
brew install php@8.1            # macOS with Homebrew
```

### 6. Create the PostgreSQL database

```sql
-- Run in psql or pgAdmin
CREATE DATABASE inventory_ga;
```

### 7. Run migrations and seed dummy data

```bash
php artisan migrate:fresh --seed
```

> This will create all tables and populate them with 500 items, 30 suppliers, 9 branches, 5,000 stock in and 4,000 stock out transactions.

### 8. Start the development server

```bash
php artisan serve
```

Access the application at: **http://127.0.0.1:8000/one**

---

## Default Login

| Field | Value |
|-------|-------|
| Email | `admin@zapexpress.com` |
| Password | `admin123` |

> Change the admin password after first login in a production environment.

---

## Project Structure

```
app/
├── Filament/
│   ├── Pages/
│   │   ├── Dashboard.php          # Custom dashboard layout
│   │   └── ReportsPage.php        # Report generation page
│   ├── Resources/
│   │   ├── CategoryResource.php
│   │   ├── ItemResource.php
│   │   ├── SupplierResource.php
│   │   ├── BranchResource.php
│   │   ├── StockInResource.php
│   │   └── StockOutResource.php
│   └── Widgets/
│       ├── InventoryHealthWidget.php
│       ├── StatsOverviewWidget.php
│       ├── InventoryValueByCategoryChart.php
│       ├── MonthlyStockMovementChart.php
│       ├── TopConsumedItemsChart.php
│       ├── TopBranchConsumptionChart.php
│       ├── BusinessMetricsWidget.php
│       ├── LowStockAlertWidget.php
│       └── RecentActivityWidget.php
├── Exports/
│   ├── InventorySummaryExport.php
│   ├── StockMovementExport.php
│   ├── StockInSheet.php
│   └── StockOutSheet.php
└── Models/
    ├── Item.php
    ├── Category.php
    ├── Supplier.php
    ├── Branch.php
    ├── StockIn.php
    └── StockOut.php

database/
├── migrations/          # All table definitions
└── seeders/             # Realistic logistics dummy data

resources/views/
├── filament/widgets/    # Custom widget Blade templates
└── reports/             # PDF report templates
```

---

## Dashboard Overview

### Inventory Health Status Logic

| Status | Availability Rate | Meaning |
|--------|------------------|---------|
| Excellent | >= 97% | All items well-stocked |
| Good | >= 90% | Minor stock issues |
| Warning | >= 75% | Several items need attention |
| Critical | < 75% | Urgent restocking required |

### Business Intelligence Metrics

**Inventory Turnover** = Total Stock Out (12 months) / Average Current Stock

A higher turnover means faster inventory consumption — useful for procurement planning.

**Fast-Moving Items** = Top 20% of SKUs by consumption volume in the last 12 months.

**Slow-Moving Items** = Active SKUs with zero stock out transactions in the last 12 months.

---

## Report Exports

Navigate to **Reports > Generate Reports** in the sidebar.

| Report Type | Description |
|-------------|-------------|
| Inventory Summary | All active items with stock levels, pricing, and inventory value |
| Stock Movement | All stock in and stock out transactions (date range filter available) |
| Low Stock Report | Items currently at or below their minimum stock threshold |

Available formats: **PDF** (landscape A4), **Excel** (.xlsx), **CSV**

---

## Category Codes

The system uses prefixed category codes for automatic grouping in analytics:

| Prefix | Group | Examples |
|--------|-------|---------|
| `PKG-`, `LBL-` | Packaging Materials | Boxes, Bubble Wrap, Shipping Labels |
| `ITE-` | IT Equipment | Laptops, Barcode Scanners, Printers |
| `WHE-` | Warehouse Equipment | Pallet Jacks, Weighing Scales |
| `UNF-`, `VHC-` | Courier Equipment | Uniforms, Helmets, Delivery Bags |
| `OFC-` | Office Supplies | Paper, Pens, Receipt Rolls |

---

## Screenshots

> Dashboard with Inventory Health Banner, KPI Cards, and Analytics Charts
<img width="1600" height="722" alt="zap dashboard" src="https://github.com/user-attachments/assets/b3f4c131-c53f-4467-b371-eb1e624f8045" />


The system features a modern enterprise UI inspired by SAP, Oracle NetSuite, and Odoo — designed to be portfolio-ready for Data Analyst, Business Analyst, ERP Analyst, and Information Systems roles.

---

## License

This project is open-sourced for portfolio and educational purposes.

---

## Author

Built with Laravel + Filament as a portfolio project demonstrating ERP system design, inventory management logic, and enterprise dashboard development.
