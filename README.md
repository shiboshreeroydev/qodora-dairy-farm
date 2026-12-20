# Qodora Dairy Farm — Dairy Farm Management Software

Real-world dairy farm management system: milk records, analytics, customers, sales,
invoices & payments, breeding, health, feed, inventory and farm finances.

**Developed by Shiboshree Roy · Qodora Software Solution Service Ltd., Bangladesh**

- **Stack:** Laravel 11 · PHP ^8.2 · MySQL (SQLite default for demo) · Tailwind CSS · JavaScript
- **UI:** Dark navy sidebar, white cards, blue primary, green badges, dialog/modal forms,
  AngularJS-style top-right toaster, FontAwesome + Material icons, fully responsive
- **Currency:** BDT ৳ by default (configurable) · Milk measured in litres
- **Charts:** Built-in SVG charts (no chart library needed)

---

## Quick Start on Windows (XAMPP)

Requirements: **XAMPP with PHP 8.2+** and **Composer** (getcomposer.org).

1. Unzip the project, e.g. to `C:\xampp\htdocs\qodora-dairy-farm`
2. Double-click **`run-xampp.bat`** — it installs dependencies, creates `.env`,
   generates the app key, creates the SQLite demo database, migrates + seeds demo
   data, and starts the server.
3. Open **http://localhost:8000** in your browser.

### Demo logins (change immediately after first login!)

| Role    | Email                  | Password   |
|---------|------------------------|------------|
| Admin   | admin@qodora.local     | admin123   |
| Manager | manager@qodora.local   | manager123 |
| Staff   | staff@qodora.local     | staff123   |

### Manual setup (any OS)

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

### Using MySQL instead of SQLite (recommended for production)

1. In phpMyAdmin create a database named `qodora_dairy`.
2. In `.env` set:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=qodora_dairy
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Run `php artisan migrate --seed`.

> ⚠️ `migrate:fresh --seed` **deletes all existing data** and reloads demo data.
> Only use it on a fresh/demo install.

---

## Features

### Dashboard
KPI cards (today's milk, animals recorded/missing, avg/animal, month revenue,
outstanding), 14-day production trend chart, live alerts (missing records,
vaccination due, calving due, low stock, milk-withdrawal), top producers.

### Animals
Full profiles (tag, name, breed, cow/buffalo, DOB/age, gender, status
milking/dry/pregnant/calf/sold/dead, section/shed, purchase date/price, photo,
mother/father tag, last calving, notes), search & filters, animal detail page with
milk history chart + Breeding / Health / Weight & Score tabs.

### Milk Records (core)
- Per-animal daily record with 1st/2nd/3rd session litres — **unique per animal+date**
  (saving again updates, never duplicates)
- Filters: search tag, Today / Yesterday / This Week / This Month / Custom range
- Summary cards: total, recorded/total animals, avg/animal, missing, incomplete
- **Missing animals shown as pink rows with +Add**, incomplete = amber badge,
  complete = green badge
- Add/Edit dialog with searchable animal dropdown and live total
- **Bulk Entry screen**: all milking animals, yesterday's value shown, live total +
  recorded counter, Save All
- **CSV export**, **Print/PDF report**, and **CSV import with preview**
  (new / duplicate-will-update / error rows) for milk-meter files:
  `tag,date,session1,session2,session3`

### Total Milk Record
Daily farm totals (sessions, total, animals, avg/animal), period total / daily
average / best day cards, production trend chart, CSV export + print.

### Milk Analytics
Last 7/30/90/365 days: total production, daily avg, cows tracked, revenue, litres
sold, avg price/litre, quality status, dry-off candidates; trend, session
comparison and monthly charts; Top Producers ranking with progress bars; Needs
Attention (low producers + dropped >20% vs previous day); Fresh Cows with days in
milk; **Monthly Production Targets** (actual auto-calculated, progress %, variance);
**Quality Records** (fat%, protein%, SNF%, SCC, bulk tank temp) with alerts.

### Customers, Milk Sales, Invoices & Payments
- Customers (household/shop/dairy/company) with period litres/revenue and
  auto-calculated balance; customer detail with Sales / Invoices / Payments tabs
- Milk Sales with session litres, price/litre, fixed-price flag, pickup details,
  temperature, sample ID, live totals, Paid/Partial/Unpaid status, CSV export,
  and a warning if litres sold exceed recorded production
- **Invoices**: generate monthly per customer (uninvoiced sales only) or per sale,
  printable A4 invoice with farm header/logo, lines, totals, paid/outstanding
- **Record Payment** dialog: date, amount, method (Cash / bKash / Nagad / Bank),
  reference — balances and statuses update automatically

### Farm Modules
- **Scoring System** — Body Condition Score records per animal
- **Animal Weight** — weight records, latest weight + gain, gain chart
- **Crops Management** — plots, sowing/harvest, yield, cost
- **Farm Finances** — income/expense ledger, categories, monthly summary
  (milk sales included in income)
- **Feed Management** — feed items, stock in/out (stock auto-adjusts), daily
  rations per group/animal, low-stock alerts
- **Inventory** — items, stock, transactions, low-stock highlighting
- **Breeding** — heat, insemination/AI (**expected calving auto = AI + 283 days**),
  pregnancy check, calving (updates animal to milking + last calving date), dry-off
- **Health & Vaccination** — treatments with **milk-withdrawal days** (active
  withdrawal warning), vaccination schedule + due alerts, deworming, mastitis

### Users, Roles & Settings
- Roles: **Admin** (everything incl. users/settings), **Manager** (all operations
  incl. delete + invoice generation), **Staff** (daily entry, no delete)
- Settings: farm name/logo/address/phone, currency symbol, default milk price,
  sessions per day (2 or 3), invoice prefix

### Demo data included
14 animals (mixed breeds/status incl. buffalo, pregnant, dry, calves), 45 days of
milk records, 5 customers, 44 days of sales (always ≤ production), invoices with
paid/partial/unpaid examples, payments, targets, quality, breeding, health, feed,
inventory, crops and finance records — so every screen works immediately.

---

## Tests

```bash
php vendor/bin/phpunit
```

Feature tests cover: login, animal CRUD + unique tag, milk record
unique-per-day + totals + complete/incomplete, missing-animals calculation,
bulk entry, sale → invoice → payment balance math, production target progress,
staff permission limits, breeding auto-calving date, feed stock adjustment,
and every main page loading (HTTP 200).

## Honest limits

- Tailwind CSS, FontAwesome and fonts load from CDN — **internet is required**
  for styling/icons (all data and calculations work locally).
- Single-farm system (no multi-farm/multi-tenant), no SMS/email sending,
  no mobile app — the web UI is responsive and works on phone browsers.
- Invoice PDF is browser Print → Save as PDF (A4 layout provided).
- Demo passwords above are for first login only — change them and set a real
  farm name/logo in Settings before real use.
- Back up your database regularly (`database/database.sqlite` or MySQL dump);
  the app does not auto-backup.

## License

Proprietary — Qodora Software Solution Service Ltd. Original code written for
Qodora Dairy Farm.
