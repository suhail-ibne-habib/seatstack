<?php

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

$id = (int) ($_GET['id'] ?? 0);

$booking = null;
if ($id > 0) {
    $stmt = mysqli_prepare(
        $conn,
        'SELECT b.id, b.travel_date, b.seat_number, b.passenger_name, b.passenger_phone,
                b.price, b.status, b.created_at,
                d.name AS destination_name,
                u.name AS booked_by_name
         FROM bookings b
         INNER JOIN destinations d ON d.id = b.destination_id
         INNER JOIN users u ON u.id = b.booked_by
         WHERE b.id = ?
         LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $booking = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($stmt);
}

$page_title = $booking ? ('Ticket #' . (int) $booking['id']) : 'Ticket not found';
require __DIR__ . '/includes/header.php';

if (!$booking):
?>
<div class="alert alert-warning" role="alert">
    Ticket not found.
</div>
<p><a href="/seatstack/book.php">Book a seat</a></p>
<?php
require __DIR__ . '/includes/footer.php';
exit;
endif;
?>
<div class="card shadow-sm ticket-card" style="max-width: 28rem;">
    <div class="card-body p-4">
        <h1 class="h4 mb-3">Ticket #<?= (int) $booking['id'] ?></h1>
        <dl class="row mb-0">
            <dt class="col-5 text-muted">From</dt>
            <dd class="col-7"><?= htmlspecialchars(FROM_CITY) ?></dd>

            <dt class="col-5 text-muted">To</dt>
            <dd class="col-7"><?= htmlspecialchars($booking['destination_name']) ?></dd>

            <dt class="col-5 text-muted">Travel date</dt>
            <dd class="col-7"><?= htmlspecialchars($booking['travel_date']) ?></dd>

            <dt class="col-5 text-muted">Seat</dt>
            <dd class="col-7"><?= (int) $booking['seat_number'] ?></dd>

            <dt class="col-5 text-muted">Passenger</dt>
            <dd class="col-7"><?= htmlspecialchars($booking['passenger_name']) ?></dd>

            <dt class="col-5 text-muted">Phone</dt>
            <dd class="col-7"><?= htmlspecialchars($booking['passenger_phone']) ?></dd>

            <dt class="col-5 text-muted">Price</dt>
            <dd class="col-7"><?= htmlspecialchars(number_format((float) $booking['price'], 2)) ?></dd>

            <dt class="col-5 text-muted">Status</dt>
            <dd class="col-7 text-capitalize"><?= htmlspecialchars($booking['status']) ?></dd>

            <dt class="col-5 text-muted">Booked by</dt>
            <dd class="col-7"><?= htmlspecialchars($booking['booked_by_name']) ?></dd>

            <dt class="col-5 text-muted">Booked at</dt>
            <dd class="col-7"><?= htmlspecialchars($booking['created_at']) ?></dd>
        </dl>
    </div>
</div>

<div class="mt-3 d-print-none">
    <button type="button" class="btn btn-outline-secondary me-2" onclick="window.print()">Print</button>
    <a class="btn btn-primary" href="/seatstack/seats.php?travel_date=<?= urlencode($booking['travel_date']) ?>">Book another seat</a>
</div>
<?php
require __DIR__ . '/includes/footer.php';
