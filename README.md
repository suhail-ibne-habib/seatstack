# SeatStack

Simple bus counter ticket system for XAMPP (PHP + MySQLi + Bootstrap). From city is always **Dhaka**; one bus per travel day; staff book seats at the counter.

## Setup

1. Start Apache and MySQL in XAMPP.
2. Import `database.sql` in phpMyAdmin (creates the `seatstack` database, tables, and seed data).
3. Confirm DB credentials in `config/db.php` match your MySQL user.
4. Open [http://localhost/seatstack/](http://localhost/seatstack/).

## Default logins

| Role    | Username  | Password    |
|---------|-----------|-------------|
| Admin   | `admin`   | `admin123`  |
| Counter | `counter` | `counter123`|

## Folder purpose

| Path | Purpose |
|------|---------|
| `config/` | Database connection and app constants |
| `includes/` | Auth helpers, shared header/footer |
| `assets/css/` | Seat map and app shell styles |
| `admin/` | Destinations and bookings management |
| Root `*.php` | Login, booking flow, ticket |

## Docs

- [`plan.md`](plan.md) — product rules and architecture
- [`stacks.md`](stacks.md) — tech choices and conventions
- [`agent.md`](agent.md) — agent/build guidance
- [`steps.md`](steps.md) — file-by-file build checklist
