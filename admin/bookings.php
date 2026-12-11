<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$filter_date = trim((string) ($_GET['travel_date'] ?? ''));
$filter_status = trim((string) ($_GET['status'] ?? ''));

$dt = DateTime::createFromFormat('Y-m-d', $filter_date);
if (!$dt || $dt->format('Y-m-d') !== $filter_date) {
    $filter_date = '';
}

if (!in_array($filter_status, ['booked', 'cancelled'], true)) {
    $filter_status = '';
}

$sql = 'SELECT b.id, b.travel_date, b.seat_number, b.passenger_name, b.passenger_phone,
               b.price, b.status, b.created_at,
               d.name AS destination_name,
               u.name AS counter_name
        FROM bookings b
        INNER JOIN destinations d ON d.id = b.destination_id
        INNER JOIN users u ON u.id = b.booked_by
        WHERE 1=1';
$types = '';
$params = [];

if ($filter_date !== '') {
    $sql .= ' AND b.travel_date = ?';
    $types .= 's';
    $params[] = $filter_date;
}

if ($filter_status !== '') {
    $sql .= ' AND b.status = ?';
    $types .= 's';
    $params[] = $filter_status;
}

$sql .= ' ORDER BY b.travel_date DESC, b.seat_number ASC, b.id DESC';

$bookings = [];
$stmt = mysqli_prepare($conn, $sql);
if ($stmt) {
    if ($types !== '') {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $bookings[] = $row;
    }
    mysqli_stmt_close($stmt);
}

$flash_error = $_SESSION['flash_error'] ?? '';
$flash_success = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_error'], $_SESSION['flash_success']);

$page_title = 'Bookings';
require __DIR__ . '/../includes/header.php';
?>
<?php if ($flash_error !== ''): ?>
    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($flash_error) ?></div>
<?php endif; ?>
<?php if ($flash_success !== ''): ?>
    <div class="alert alert-success" role="alert"><?= htmlspecialchars($flash_success) ?></div>
<?php endif; ?>

<form method="get" action="/seatstack/admin/bookings.php" class="row g-3 mb-4 align-items-end">
    <div class="col-auto">
        <label for="travel_date" class="form-label">Travel date</label>
        <input type="date" class="form-control" id="travel_date" name="travel_date" value="<?= htmlspecialchars($filter_date) ?>">
    </div>
    <div class="col-auto">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status">
            <option value="">All</option>
            <option value="booked" <?= $filter_status === 'booked' ? 'selected' : '' ?>>Booked</option>
            <option value="cancelled" <?= $filter_status === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="/seatstack/admin/bookings.php" class="btn btn-outline-secondary">Clear</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle bg-white">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Seat</th>
                <th>To</th>
                <th>Passenger</th>
                <th>Phone</th>
                <th>Price</th>
                <th>Status</th>
                <th>Counter</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($bookings) === 0): ?>
                <tr>
                    <td colspan="11" class="text-muted">No bookings found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($bookings as $row): ?>
                    <tr>
                        <td><?= (int) $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['travel_date']) ?></td>
                        <td><?= (int) $row['seat_number'] ?></td>
                        <td><?= htmlspecialchars($row['destination_name']) ?></td>
                        <td><?= htmlspecialchars($row['passenger_name']) ?></td>
                        <td><?= htmlspecialchars($row['passenger_phone']) ?></td>
                        <td><?= htmlspecialchars(number_format((float) $row['price'], 2)) ?></td>
                        <td class="text-capitalize"><?= htmlspecialchars($row['status']) ?></td>
                        <td><?= htmlspecialchars($row['counter_name']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                        <td>
                            <?php if ($row['status'] === 'booked'): ?>
                                <form method="post" action="/seatstack/admin/booking_cancel.php" class="d-inline" onsubmit="return confirm('Cancel this booking?');">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <?php if ($filter_date !== ''): ?>
                                        <input type="hidden" name="travel_date" value="<?= htmlspecialchars($filter_date) ?>">
                                    <?php endif; ?>
                                    <?php if ($filter_status !== ''): ?>
                                        <input type="hidden" name="status" value="<?= htmlspecialchars($filter_status) ?>">
                                    <?php endif; ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php
require __DIR__ . '/../includes/footer.php';
