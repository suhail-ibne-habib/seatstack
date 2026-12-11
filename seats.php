<?php

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

$travel_date = $_POST['travel_date'] ?? $_GET['travel_date'] ?? '';
$travel_date = is_string($travel_date) ? trim($travel_date) : '';

$dt = DateTime::createFromFormat('Y-m-d', $travel_date);
if (!$dt || $dt->format('Y-m-d') !== $travel_date) {
    $_SESSION['flash_error'] = 'Invalid travel date. Please pick a date.';
    header('Location: /seatstack/book.php');
    exit;
}

$occupied = [];
$stmt = mysqli_prepare(
    $conn,
    "SELECT seat_number FROM bookings WHERE travel_date = ? AND status = 'booked'"
);
mysqli_stmt_bind_param($stmt, 's', $travel_date);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
while ($row = mysqli_fetch_assoc($result)) {
    $occupied[] = (int) $row['seat_number'];
}
mysqli_stmt_close($stmt);

$destinations = [];
$dest_result = mysqli_query(
    $conn,
    'SELECT id, name, price FROM destinations WHERE is_active = 1 ORDER BY name'
);
if ($dest_result) {
    while ($row = mysqli_fetch_assoc($dest_result)) {
        $destinations[] = $row;
    }
}

$flash_error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);

$page_title = 'Seats — ' . $travel_date;
require __DIR__ . '/includes/header.php';
?>
<?php if ($flash_error !== ''): ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($flash_error) ?>
    </div>
<?php endif; ?>

<p class="mb-2">
    From <strong><?= htmlspecialchars(FROM_CITY) ?></strong>
    · Travel date <strong><?= htmlspecialchars($travel_date) ?></strong>
</p>
<p class="mb-3">
    <a href="/seatstack/book.php">Change date</a>
</p>

<div class="d-flex gap-3 mb-3 small">
    <span><span class="seat seat-vacant" style="width:1.5rem;height:1.5rem;font-size:0;vertical-align:middle;"></span> Vacant</span>
    <span><span class="seat seat-occupied" style="width:1.5rem;height:1.5rem;font-size:0;vertical-align:middle;"></span> Occupied</span>
</div>

<div class="seat-map with-aisle mb-4" id="seatMap" role="group" aria-label="Seat map">
<?php for ($seat = 1; $seat <= SEAT_COUNT; $seat++): ?>
    <?php
    $is_occupied = in_array($seat, $occupied, true);
    $classes = 'seat ' . ($is_occupied ? 'seat-occupied' : 'seat-vacant');
    ?>
    <?php if ($is_occupied): ?>
        <div class="<?= $classes ?>" aria-disabled="true" title="Occupied"><?= $seat ?></div>
    <?php else: ?>
        <button type="button" class="<?= $classes ?>" data-seat="<?= $seat ?>" aria-pressed="false"><?= $seat ?></button>
    <?php endif; ?>
    <?php if ($seat % 4 === 2): ?>
        <div class="aisle" aria-hidden="true"></div>
    <?php endif; ?>
<?php endfor; ?>
</div>

<form method="post" action="/seatstack/book_save.php" id="bookingForm" class="row g-3" style="max-width: 28rem;">
    <input type="hidden" name="travel_date" value="<?= htmlspecialchars($travel_date) ?>">
    <input type="hidden" name="seat_number" id="seat_number" value="" required>

    <div class="col-12">
        <label for="destination_id" class="form-label">Destination</label>
        <select class="form-select" id="destination_id" name="destination_id" required>
            <option value="">Select destination</option>
            <?php foreach ($destinations as $dest): ?>
                <option value="<?= (int) $dest['id'] ?>">
                    <?= htmlspecialchars($dest['name']) ?> — <?= htmlspecialchars(number_format((float) $dest['price'], 2)) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-12">
        <label for="passenger_name" class="form-label">Passenger name</label>
        <input type="text" class="form-control" id="passenger_name" name="passenger_name" required maxlength="100">
    </div>

    <div class="col-12">
        <label for="passenger_phone" class="form-label">Passenger phone</label>
        <input type="text" class="form-control" id="passenger_phone" name="passenger_phone" required maxlength="20">
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary" id="confirmBooking">Confirm booking</button>
    </div>
</form>

<script>
(function () {
    var map = document.getElementById('seatMap');
    var seatInput = document.getElementById('seat_number');
    var form = document.getElementById('bookingForm');
    if (!map || !seatInput || !form) return;

    map.addEventListener('click', function (e) {
        var btn = e.target.closest('button.seat-vacant');
        if (!btn || !map.contains(btn)) return;

        var selected = map.querySelectorAll('.seat-selected');
        for (var i = 0; i < selected.length; i++) {
            selected[i].classList.remove('seat-selected');
            selected[i].setAttribute('aria-pressed', 'false');
        }

        btn.classList.add('seat-selected');
        btn.setAttribute('aria-pressed', 'true');
        seatInput.value = btn.getAttribute('data-seat') || '';
    });

    form.addEventListener('submit', function (e) {
        if (!seatInput.value) {
            e.preventDefault();
            alert('Please select a vacant seat.');
        }
    });
})();
</script>
<?php
require __DIR__ . '/includes/footer.php';
