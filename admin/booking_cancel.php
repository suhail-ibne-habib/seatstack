<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$id = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
} else {
    $id = (int) ($_GET['id'] ?? 0);
}

$return_date = trim((string) ($_POST['travel_date'] ?? $_GET['travel_date'] ?? ''));
$return_status = trim((string) ($_POST['status'] ?? $_GET['status'] ?? ''));

$qs = [];
$dt = DateTime::createFromFormat('Y-m-d', $return_date);
if ($dt && $dt->format('Y-m-d') === $return_date) {
    $qs['travel_date'] = $return_date;
}
if (in_array($return_status, ['booked', 'cancelled'], true)) {
    $qs['status'] = $return_status;
}
$redirect = '/seatstack/admin/bookings.php' . ($qs ? ('?' . http_build_query($qs)) : '');

if ($id < 1) {
    $_SESSION['flash_error'] = 'Invalid booking.';
    header('Location: ' . $redirect);
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "UPDATE bookings SET status = 'cancelled' WHERE id = ? AND status = 'booked'"
);
if (!$stmt) {
    $_SESSION['flash_error'] = 'Could not cancel booking.';
    header('Location: ' . $redirect);
    exit;
}

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$affected = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

if ($affected > 0) {
    $_SESSION['flash_success'] = 'Booking cancelled. Seat is vacant again.';
} else {
    $_SESSION['flash_error'] = 'Booking not found or already cancelled.';
}

header('Location: ' . $redirect);
exit;
