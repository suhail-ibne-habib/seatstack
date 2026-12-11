# SeatStack — Tech Stack

## Runtime

| Layer | Choice | Why |
|-------|--------|-----|
| Server | **XAMPP** (Apache + MySQL + PHP) on Windows | Local counter PC / training setup |
| Language | **PHP 8.x** (procedural style) | Simple, matches “no framework” learning goal |
| DB driver | **MySQLi** (procedural API) | User requirement; prepared statements for safety |
| Database | **MySQL / MariaDB** (via XAMPP) | Default XAMPP database |
| Frontend | **HTML5** + **Bootstrap 5** (CDN) | Fast UI without a build step |
| CSS extra | Small `assets/css/app.css` | Seat vacant/occupied colors only |
| JS | Minimal vanilla JS (optional) | Show selected seat number in form; no SPA |

## Libraries (CDN only)

- Bootstrap 5 CSS + JS bundle from jsDelivr or cdn.jsdelivr.net
- No Composer, no npm, no Laravel, no React

## Project conventions

- Database name: `seatstack`
- Charset: `utf8mb4`
- Passwords: `password_hash()` / `password_verify()` (PASSWORD_DEFAULT)
- Sessions: PHP native `$_SESSION` after `session_start()` in `config/db.php` or `includes/auth.php`
- SQL: always prepared statements for user input (`mysqli_prepare`, `bind_param`, `execute`)
- Money: `DECIMAL(10,2)` in DB; display with 2 decimals (BDT)
- Dates: `Y-m-d` in forms and DB; display as readable local date in UI

## Roles

| Role | Capabilities |
|------|----------------|
| `counter` | Login, pick date, book seats, view ticket |
| `admin` | Everything counter can do + manage destinations/prices + list/cancel bookings |

## Fixed business constants (code)

| Constant | Value | Where |
|----------|-------|--------|
| From city | `Dhaka` | Display only (not a DB column choice) |
| Seat count | `40` | Constant in booking/seat pages |
| Seat layout | 10 rows × 4 (2 \| aisle \| 2) | `seats.php` rendering |

## Environment defaults (local)

```
Host:     localhost
User:     root
Password: (empty on default XAMPP)
Database: seatstack
App URL:  http://localhost/seatstack/
```

Change credentials only in `config/db.php`.

## Security baseline (still simple)

1. Prepared statements for all dynamic SQL
2. `htmlspecialchars()` on every echoed user/DB string
3. Session auth gates on every protected page
4. Admin-only pages call `require_admin()`
5. POST handlers check login before insert/update/delete
6. No secrets in git beyond empty local defaults; do not commit production passwords

## What we deliberately do not use

- PDO (user asked mysqli)
- REST API / JSON SPA
- Redis / queues
- ORM / migrations tooling (one `database.sql` file is enough)
