# SeatStack — Micro Steps (file by file)

Use this checklist while building. Each bullet is one tiny action. Check them off mentally as you code.

---

## 0. Project bootstrap

### 0.1 Create folders

1. Create folder `config/`
2. Create folder `includes/`
3. Create folder `assets/`
4. Create folder `assets/css/`
5. Create folder `admin/`

### 0.2 Docs already done

1. Confirm `plan.md` exists
2. Confirm `stacks.md` exists
3. Confirm `agent.md` exists
4. Confirm this `steps.md` exists

---

## 1. `database.sql`

1. Open a new file `database.sql`
2. Write `CREATE DATABASE IF NOT EXISTS seatstack`
3. Write `USE seatstack`
4. Set `DEFAULT CHARACTER SET utf8mb4`
5. Create table `users` with columns: `id`, `name`, `username`, `password`, `role`, `created_at`
6. Make `username` UNIQUE
7. Make `role` ENUM(`admin`,`counter`)
8. Create table `destinations` with: `id`, `name`, `price`, `is_active`, `created_at`
9. Create table `bookings` with: `id`, `travel_date`, `seat_number`, `destination_id`, `passenger_name`, `passenger_phone`, `price`, `status`, `booked_by`, `created_at`
10. Make `status` ENUM(`booked`,`cancelled`) default `booked`
11. Add INDEX on `bookings(travel_date)`
12. Add INDEX on `bookings(status)`
13. Add FOREIGN KEY `destination_id` → `destinations(id)`
14. Add FOREIGN KEY `booked_by` → `users(id)`
15. INSERT admin user with `password_hash` for `admin123` (generate hash in PHP once, paste result)
16. INSERT counter user with hash for `counter123`
17. INSERT sample destinations (Chittagong, Sylhet, Rajshahi, Khulna, Cox's Bazar) with prices
18. Save file
19. Import via phpMyAdmin or `mysql` CLI

---

## 2. `config/db.php`

1. Create file `config/db.php`
2. Define `$DB_HOST = 'localhost'`
3. Define `$DB_USER = 'root'`
4. Define `$DB_PASS = ''`
5. Define `$DB_NAME = 'seatstack'`
6. Call `mysqli_connect(...)` into `$conn`
7. If connect fails: `die` with a short error message
8. Call `mysqli_set_charset($conn, 'utf8mb4')`
9. If session not started: `session_start()`
10. Define constant `SEAT_COUNT` = `40`
11. Define constant `FROM_CITY` = `'Dhaka'`
12. Do not close HTML here — this file is include-only
13. End file with no closing `?>` (avoid accidental whitespace)

---

## 3. `includes/auth.php`

1. Create `includes/auth.php`
2. Require `config/db.php` if `$conn` not set (or document that callers include db first)
3. Write function `is_logged_in()`: return isset `$_SESSION['user_id']`
4. Write function `current_user()`: return array of id, name, username, role from session
5. Write function `require_login()`: if not logged in, `header` redirect to `login.php` then `exit`
6. Write function `require_admin()`: call `require_login()` then if role !== `admin` redirect dashboard + exit
7. Write function `login_user($row)`: set session keys from DB row
8. Write function `logout_user()`: `session_unset`, `session_destroy`

---

## 4. `includes/header.php`

1. Create `includes/header.php`
2. Accept that `$page_title` may be set by caller
3. Output `<!DOCTYPE html>`
4. Output `<html lang="en">`
5. Output `<head>` with charset UTF-8
6. Output viewport meta
7. Output `<title>` using `$page_title` + ` | SeatStack`
8. Link Bootstrap 5 CSS CDN
9. Link `assets/css/app.css`
10. Close `</head>`, open `<body>`
11. Output a Bootstrap navbar with brand text `SeatStack`
12. If logged in: show user name and role
13. If logged in: link Dashboard
14. If logged in and admin: link Destinations, Bookings
15. If logged in: link Book seats, Logout
16. If not logged in: link Login
17. Open a `<main class="container py-4">` wrapper

---

## 5. `includes/footer.php`

1. Create `includes/footer.php`
2. Close `</main>`
3. Optional small footer text: `SeatStack — Dhaka bus counter`
4. Include Bootstrap 5 JS bundle CDN
5. Close `</body></html>`

---

## 6. `assets/css/app.css`

1. Create `assets/css/app.css`
2. Style `.seat` as a button-sized box
3. Style `.seat-vacant` (e.g. green outline / light green)
4. Style `.seat-occupied` (e.g. muted gray, not clickable look)
5. Style `.seat-selected` (stronger border)
6. Style `.seat-map` as CSS grid: 4 columns with gap
7. Style aisle spacer if using empty grid cell
8. Keep colors calm; no purple glow theme

---

## 7. `index.php` (micro steps)

1. Create `index.php` at project root
2. Require `config/db.php`
3. Require `includes/auth.php`
4. Check `is_logged_in()`
5. If **yes** logged in: `header('Location: dashboard.php')`
6. Then `exit`
7. If **no** logged in: `header('Location: login.php')`
8. Then `exit`
9. Do **not** print any HTML in this file
10. Do **not** query the database in this file
11. File purpose: **router only** — decide first screen

---

## 8. `login.php`

1. Create `login.php`
2. Require `config/db.php` and `includes/auth.php`
3. If already logged in: redirect `dashboard.php` and exit
4. Initialize `$error = ''`
5. If request method is POST:
6. Read `username` and `password` from `$_POST` with null coalescing
7. Trim username
8. If either empty: set `$error = 'Username and password required'`
9. Else prepare SQL: `SELECT id, name, username, password, role FROM users WHERE username = ? LIMIT 1`
10. Bind username as string
11. Execute and get result
12. If no row: `$error = 'Invalid login'`
13. Else `password_verify` against hash
14. If verify fails: `$error = 'Invalid login'`
15. If verify ok: call `login_user($row)`
16. Redirect `dashboard.php` and exit
17. Set `$page_title = 'Login'`
18. Include `header.php`
19. Show Bootstrap card with form `method="post"`
20. Input username
21. Input password
22. Submit button `Login`
23. If `$error` not empty: show alert danger
24. Include `footer.php`

---

## 9. `logout.php`

1. Create `logout.php`
2. Require `config/db.php` and `includes/auth.php`
3. Call `logout_user()`
4. Redirect to `login.php`
5. Exit
6. No HTML

---

## 10. `dashboard.php`

1. Create `dashboard.php`
2. Require db + auth
3. Call `require_login()`
4. Set `$page_title = 'Dashboard'`
5. Include header
6. Show welcome: user name + role
7. Show note: From city is always Dhaka
8. Card/link: **Book seats** → `book.php`
9. If role is admin:
10. Link **Destinations & prices** → `admin/destinations.php`
11. Link **All bookings** → `admin/bookings.php`
12. Include footer

---

## 11. `book.php` (pick date)

1. Create `book.php`
2. Require db + auth + `require_login()`
3. Set page title `Select travel date`
4. Include header
5. Show text: From **Dhaka** — one bus per day — seats shared
6. Form GET or POST to `seats.php`
7. Date input `name="travel_date"` required, `min` = today
8. Submit button `Show seats`
9. Include footer

---

## 12. `seats.php` (seat map + form)

1. Create `seats.php`
2. Require db + auth + `require_login()`
3. Read `travel_date` from GET/POST
4. Validate date format `Y-m-d`
5. If invalid: redirect back to `book.php` with message
6. Prepare query: select `seat_number` from `bookings` where `travel_date = ?` AND `status = 'booked'`
7. Fetch into `$occupied` array (list of ints)
8. Load active destinations: `SELECT id, name, price FROM destinations WHERE is_active = 1 ORDER BY name`
9. Set page title `Seats — {date}`
10. Include header
11. Show From Dhaka + travel date
12. Legend: vacant / occupied
13. Loop seat `1` to `SEAT_COUNT`
14. For each seat: if in `$occupied` render occupied button/div disabled
15. Else render vacant control (radio or button setting hidden `seat_number`)
16. Render layout in rows of 4 with visual aisle (seats 1-2 | gap | 3-4 pattern)
17. Below map: form POST → `book_save.php`
18. Hidden input `travel_date`
19. Hidden or selected `seat_number`
20. Select destination (`destination_id`) required
21. Input passenger name required
22. Input passenger phone required
23. Submit `Confirm booking`
24. Include footer
25. Optional tiny script: clicking vacant seat fills hidden seat field and toggles `.seat-selected`

---

## 13. `book_save.php`

1. Create `book_save.php`
2. Require db + auth + `require_login()`
3. Allow POST only; else redirect `book.php`
4. Read `travel_date`, `seat_number`, `destination_id`, `passenger_name`, `passenger_phone`
5. Trim strings
6. Validate date, seat between 1 and SEAT_COUNT, destination id int, name/phone non-empty
7. If invalid: set session flash error, redirect seats
8. Begin transaction `mysqli_begin_transaction($conn)`
9. Re-check seat free: SELECT id FROM bookings WHERE travel_date=? AND seat_number=? AND status='booked' LIMIT 1
10. If found: rollback, flash “Seat already booked”, redirect seats
11. Load destination price: SELECT price FROM destinations WHERE id=? AND is_active=1
12. If missing: rollback, error, redirect
13. INSERT booking with status `booked`, `price` from destination, `booked_by` = session user id
14. Commit
15. Get insert id
16. Redirect `ticket.php?id={id}`
17. Exit
18. On mysqli error: rollback and show safe error

---

## 14. `ticket.php`

1. Create `ticket.php`
2. Require db + auth + `require_login()`
3. Read `id` from GET as int
4. JOIN booking + destination + user (booked_by name)
5. If not found: 404-style message
6. Include header
7. Show ticket card: Ticket #, From Dhaka, To name, date, seat, passenger, phone, price, status, booked by, time
8. Button print (`window.print`)
9. Link back to book another seat same date
10. Include footer

---

## 15. `admin/destinations.php`

1. Create `admin/destinations.php`
2. Require `../config/db.php` and `../includes/auth.php`
3. Call `require_admin()`
4. SELECT all destinations ORDER BY name
5. Include header (adjust relative CSS paths OR use root-absolute `/seatstack/...` — pick one style and stick to it)
6. Table: name, price, active, actions Edit
7. Form at top/bottom: add name + price → POST `destination_save.php`
8. Include footer

---

## 16. `admin/destination_edit.php`

1. Require admin
2. Load destination by id
3. Form: name, price, is_active checkbox
4. POST to `destination_save.php` with id

---

## 17. `admin/destination_save.php`

1. Require admin, POST only
2. If id present: UPDATE name, price, is_active
3. Else: INSERT name, price, is_active=1
4. Redirect `destinations.php`

---

## 18. `admin/bookings.php`

1. Require admin
2. Optional filters: travel_date, status
3. SELECT bookings JOIN destinations JOIN users
4. Table columns: id, date, seat, to, passenger, phone, price, status, counter, created
5. If status booked: link/button Cancel → `booking_cancel.php`
6. Include header/footer

---

## 19. `admin/booking_cancel.php`

1. Require admin
2. POST or GET id (prefer POST)
3. UPDATE bookings SET status='cancelled' WHERE id=? AND status='booked'
4. Redirect back to bookings list
5. Seat becomes vacant automatically (query only `booked`)

---

## 20. `README.md`

1. Create README
2. Write: import `database.sql` in phpMyAdmin
3. Write: open `http://localhost/seatstack/`
4. Write default logins
5. Write folder purpose one-liner
6. Point to `plan.md`, `stacks.md`, `agent.md`, `steps.md`

---

## Build sequence (do in this order)

1. Docs (done)
2. `database.sql` → import
3. `config/db.php`
4. `includes/auth.php`
5. `includes/header.php` + `footer.php`
6. `assets/css/app.css`
7. `index.php`
8. `login.php` + `logout.php`
9. `dashboard.php`
10. `book.php` → `seats.php` → `book_save.php` → `ticket.php`
11. Admin destination pages
12. Admin bookings + cancel
13. `README.md`
14. Manual test: login counter → book seat → login admin → cancel → seat free again

---

## Manual test micro checklist

1. Import SQL with no errors
2. Visit `/seatstack/` → lands on login
3. Login as counter
4. Open Book seats, pick today
5. See 40 vacant seats
6. Book seat 1 to Chittagong with fake passenger
7. See ticket page with price 800 (or seeded price)
8. Reload seats: seat 1 occupied
9. Try booking seat 1 again → error
10. Logout, login admin
11. Change a destination price
12. Cancel booking for seat 1
13. As counter, seat 1 vacant again
14. Done
