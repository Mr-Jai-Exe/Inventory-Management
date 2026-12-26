# Stockline — Inventory Management

A PHP 8 + SQLite web application for tracking organizational inventory across departments, buildings, and rooms. Fixed assets are serialized and traced unit-by-unit; consumables are counted by quantity. Every movement — receiving, distribution, custody changes, write-offs — is signed to a ledger.

## Features

- **Stock register** — fixed assets (one serial per unit) and consumables (counted by quantity), with search, type filters, and CSV export
- **Receiving** — record inbound stock; fixed assets require one serial per unit
- **Distribution** — sign units out of the store to a department and room; serials must match quantity for fixed assets
- **Custody register** — every asset currently assigned, with disburse (return to store), transfer (change department/room), and condemn (write-off with reason)
- **Ledger** — full transaction history with action-type filters and CSV export
- **Restock watchlist** — categories carry a minimum threshold; items at or below it surface on the dashboard
- **Accounts & access** — session auth, admin/user roles, one-time admin codes for registration and password resets, admin user management
- **In-app help** — FAQ at `/help`, developer credits at `/credits`
- **Interface** — "Stockline" design system: IBM Plex Sans/Mono, warm paper-and-ink palette with pine accent, light/dark theme toggle, responsive off-canvas navigation, no CSS framework

## Stack

| Layer | Choice |
| --- | --- |
| Runtime | PHP 8 (8.1+), `pdo_sqlite` |
| Storage | SQLite (`database/inventory.sqlite`) |
| Framework | None — hand-rolled router (`src/App.php`), PDO models, plain PHP views |
| Front end | Vanilla CSS (`public/assets/app.css`), Bootstrap Icons, IBM Plex via Google Fonts |

## Quick start

```bash
# 1. Requirements: PHP 8.1+ with the pdo_sqlite extension
# 2. From the project root:
php -S 127.0.0.1:8080 -t public
# 3. Open http://127.0.0.1:8080
```

Sign in with the seeded administrator — **admin / admin123** — and change the password in Settings immediately. The SQLite database is created and migrated automatically on first run.

## Roles & access

| Ability | Admin | User |
| --- | --- | --- |
| Browse stock, ledger, help & credits | ✓ | ✓ |
| Receive stock | ✓ | — |
| Distribute / custody register | ✓ | ✓ |
| Categories & thresholds | ✓ | — |
| Users & admin codes | ✓ | — |

## App map

| Route | Purpose |
| --- | --- |
| `/dashboard` | Position tiles, restock watchlist, recent movements |
| `/inventory` | Stock register, filters, CSV export |
| `/receive` | Record inbound stock (serialized for fixed assets) |
| `/distribute` | Sign stock out to a department/room |
| `/manage` | Custody register — disburse, transfer, condemn |
| `/transactions` | Ledger with action filters and export |
| `/category` | Categories, item types, restock thresholds |
| `/profile`, `/settings` | Account details, password change |
| `/admin/users`, `/admin/codes` | User management, one-time codes |
| `/help`, `/credits` | FAQ and developer credits |

## Testing

```bash
php vendor/bin/phpunit tests/
```

Covers model behavior (inventory counts, category types, serial constraints, auth codes) and wiring of the help/credits pages.

## Project structure

```
├── public/            # web root — index.php front controller, assets
│   └── assets/app.css # the Stockline design system
├── routes/web.php     # route table
├── src/
│   ├── App.php        # router, session, DB bootstrap
│   ├── Config/        # env + database connection
│   ├── Controllers/   # one class per area, auth guards in Controller base
│   ├── Models/        # PDO data access
│   └── Views/         # plain PHP templates + layouts
├── database/          # schema migration + sqlite file
└── tests/             # PHPUnit
```

## Credits

Developed by **Mr-Jai-Exe** ([mr.jainauba@gmail.com](mailto:mr.jainauba@gmail.com)) — design & development. Also listed in-app under **Support → Credits**.

- Typography: IBM Plex Sans & Mono (Google Fonts, SIL Open Font License)
- Icons: Bootstrap Icons (MIT)
- All rights reserved.
