# SeatStack — Agent Guide

Instructions for any AI agent (or human) implementing or changing this project.

## Source of truth

1. Read **`plan.md`** for product rules and architecture.
2. Read **`stacks.md`** for allowed tech (PHP procedural, mysqli, Bootstrap 5 CDN).
3. Follow **`steps.md`** micro steps when creating or editing a file — do not skip steps.
4. Keep the app **simple**. Prefer clear PHP pages over abstractions.

## Non-negotiable product rules

- From location is always **Dhaka** (fixed label in UI; never a free “from” picker).
- Trip model is **one bus per travel date**; seats are shared that day.
- Destination (**to**) is chosen at booking; price comes from `destinations.price`.
- Store **price snapshot** on the booking row.
- Roles: `admin` and `counter` only. No public self-booking.
- Seat count is **40** unless `plan.md` is updated first.

## Coding rules

1. **Procedural PHP** — no classes unless absolutely necessary.
2. **MySQLi prepared statements** for any user-supplied value.
3. Escape output with `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`.
4. Shared bootstrap: `require` `config/db.php` then `includes/auth.php` as needed.
5. Reuse `includes/header.php` and `includes/footer.php` for HTML shell.
6. Admin pages live under `/admin/` and must call `require_admin()`.
7. Booking availability: only count rows with `status = 'booked'`.
8. On cancel: set `status = 'cancelled'` (do not delete history).
9. Do not add frameworks, Composer packages, or build tools.
10. Do not invent extra features (SMS, payment, multi-bus, passenger accounts).

## When editing

- Match existing file naming and folder layout in `plan.md`.
- Update **`steps.md`** if you add a new file or change a page’s responsibility.
- Update **`plan.md`** if business rules change (seat count, trip model, roles).
- Keep comments short and only where logic is non-obvious (e.g. unique seat check).

## Definition of done for a feature

- Works on XAMPP with `database.sql` imported.
- Counter can book a vacant seat for a date + destination.
- Occupied seat cannot be double-booked.
- Admin can change destination prices and cancel a booking.
- UI uses Bootstrap; seat colors show vacant vs occupied.
- No PHP notices/warnings on happy path.

## Default test accounts (after seed)

| Username | Password    | Role    |
|----------|-------------|---------|
| admin    | admin123    | admin   |
| counter  | counter123  | counter |

## Suggested work order

Docs → `database.sql` → config/includes → auth pages → booking flow → admin → README.

Never expand scope without updating `plan.md` first.
