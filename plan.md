# SeatStack — Bus Counter Ticket System Plan

## Goal

Build a **simple** bus counter ticket management system for XAMPP using **PHP + MySQLi + HTML + Bootstrap**.

- **From location:** always **Dhaka** (fixed, not choosable).
- **To location:** variable destinations, each with its own **price**.
- **Seats:** vacant / occupied on a visual seat map.
- **Trip model (2B):** **one bus per travel day** from Dhaka. Seats are **shared for that day**. Destination is chosen at booking time (price comes from that destination).
- **Users (1B):** **counter staff** book seats; **admin** manages destinations/prices and views/cancels bookings.

---

## Product rules

1. Staff logs in → picks a **travel date** → sees one seat map for that day.
2. Occupied seats cannot be booked again (unique `travel_date` + `seat_number`).
3. Booking requires: seat, destination (to), passenger name, phone.
4. Ticket **price** is copied from the destination row at booking time (so later price edits do not rewrite old tickets).
5. Admin can add/edit/disable destinations and cancel bookings (frees the seat).
6. No public passenger portal. No online payment. Counter cash workflow only.

---

## Architecture (high level)

```
Browser (Bootstrap UI)
    │
    ▼
PHP pages (procedural mysqli)
    │
    ▼
MySQL database: seatstack
    ├── users
    ├── destinations
    └── bookings
```

**Mental model:** one calendar day = one bus = one seat grid. Many passengers on that bus may go to different destinations; each pays that destination’s price.

```mermaid
flowchart LR
  Login[login.php] --> Dash[dashboard.php]
  Dash --> Book[book.php pick date]
  Book --> Seats[seats.php seat map]
  Seats --> Save[book_save.php]
  Dash --> Dest[admin destinations]
  Dash --> List[admin bookings]
  Save --> DB[(bookings)]
  Dest --> DestDB[(destinations)]
```

---

## Database design

### `users`

| Column     | Type         | Notes                          |
|------------|--------------|--------------------------------|
| id         | INT PK AI    |                                |
| name       | VARCHAR(100) | Display name                   |
| username   | VARCHAR(50)  | Unique login                   |
| password   | VARCHAR(255) | `password_hash()`              |
| role       | ENUM         | `admin` or `counter`           |
| created_at | DATETIME     | Default CURRENT_TIMESTAMP      |

### `destinations`

| Column     | Type          | Notes                                      |
|------------|---------------|--------------------------------------------|
| id         | INT PK AI     |                                            |
| name       | VARCHAR(100)  | To-city, e.g. Chittagong                   |
| price      | DECIMAL(10,2) | Fare from Dhaka                            |
| is_active  | TINYINT(1)    | 1 = selectable at counter                  |
| created_at | DATETIME      |                                            |

### `bookings`

| Column       | Type          | Notes                                           |
|--------------|---------------|-------------------------------------------------|
| id           | INT PK AI     | Ticket id                                       |
| travel_date  | DATE          | Which day’s bus                                 |
| seat_number  | TINYINT       | 1–40                                            |
| destination_id | INT         | FK → destinations                               |
| passenger_name | VARCHAR(100)|                                                 |
| passenger_phone | VARCHAR(20)|                                                 |
| price        | DECIMAL(10,2) | Snapshot of fare at booking time                |
| status       | ENUM          | `booked` or `cancelled`                         |
| booked_by    | INT           | FK → users                                      |
| created_at   | DATETIME      |                                                 |

**Constraint:** `UNIQUE (travel_date, seat_number)` where status is handled carefully — simplest approach: only store active bookings, or keep unique on date+seat and cancel by deleting / soft-cancel with unique only on active rows. Chosen approach: soft status `cancelled`, and uniqueness enforced in PHP by checking no existing `booked` row for that date+seat (plus optional unique index on a generated approach). Practical choice for beginners: **UNIQUE(travel_date, seat_number)** and on cancel **delete** the row OR update seat by setting status and dropping unique — cleaner for learning: keep row, set `cancelled`, and check availability with `WHERE status = 'booked'`. Use a **unique index is not applied** on soft-cancel model; enforce in booking transaction with `SELECT ... FOR UPDATE` style check or simple `INSERT` after availability query. Documented in `steps.md` / booking handler.

**Seat count:** fixed **40 seats** (layout 10 rows × 4 seats: 2 left aisle 2 right).

---

## Folder structure

```
seatstack/
├── plan.md                 # This product/architecture plan
├── stacks.md               # Tech stack and versions
├── agent.md                # Rules for AI / human implementing this repo
├── steps.md                # Micro steps for every file
├── README.md               # How to run on XAMPP
├── database.sql            # Schema + seed data
├── config/
│   └── db.php              # mysqli connection + session start helpers
├── includes/
│   ├── auth.php            # require login / require admin
│   ├── header.php          # Bootstrap nav
│   └── footer.php          # Closing tags / scripts
├── assets/
│   └── css/
│       └── app.css         # Seat map colors only
├── index.php               # Redirect by login/role
├── login.php               # Login form + handler
├── logout.php              # Destroy session
├── dashboard.php           # Role home links
├── book.php                # Pick travel date
├── seats.php               # Seat map + booking form
├── book_save.php           # POST: create booking
├── ticket.php              # View one ticket
├── admin/
│   ├── destinations.php    # List / add destinations
│   ├── destination_edit.php
│   ├── destination_save.php
│   ├── bookings.php        # List bookings
│   └── booking_cancel.php  # Cancel → free seat
└── .htaccess               # Optional: deny raw config if needed
```

---

## Page responsibilities (short)

| File | Who | Job |
|------|-----|-----|
| `index.php` | all | If logged in → dashboard; else → login |
| `login.php` | guest | Authenticate username/password |
| `dashboard.php` | staff/admin | Links: Book seats; Admin: destinations, bookings |
| `book.php` | staff/admin | Choose travel date → go to seats |
| `seats.php` | staff/admin | Show vacant/occupied; form for passenger + destination |
| `book_save.php` | staff/admin | Validate + insert booking |
| `ticket.php` | staff/admin | Print-friendly ticket summary |
| `admin/destinations.php` | admin | Manage to-locations and prices |
| `admin/bookings.php` | admin | Filter/list bookings; cancel |

---

## Default seed

- Admin: `admin` / `admin123`
- Counter: `counter` / `counter123`
- Destinations (examples): Chittagong 800, Sylhet 700, Rajshahi 650, Khulna 600, Cox's Bazar 1000

---

## Out of scope (keep simple)

- Multiple buses per day
- Seat class / AC vs non-AC
- SMS / email
- Online payment
- Passenger self-service account
- Multi-language UI

---

## Implementation order

1. Write docs: `plan.md`, `stacks.md`, `agent.md`, `steps.md`
2. `database.sql`
3. `config/db.php` + `includes/*`
4. Auth: `login.php`, `logout.php`, `index.php`, `dashboard.php`
5. Counter booking flow
6. Admin destinations + bookings
7. `README.md`
