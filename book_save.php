<?php

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /seatstack/book.php');
    exit;
}

$travel_date = trim((string) ($_POST['travel_date'] ?? ''));
$seat_number = (int) ($_POST['seat_number'] ?? 0);
$destination_id = (int) ($_POST['destination_id'] ?? 0);
$passenger_name = trim((string) ($_POST['passenger_name'] ?? ''));
$passenger_phone = trim((string) ($_POST['passenger_phone'] ?? ''));

$dt = DateTime::createFromFormat('Y-m-d', $travel_date);
$date_ok = $dt && $dt->format('Y-m-d') === $travel_date;

function seats_redirect(string $travel_date): void
{
    $qs = $travel_date !== '' ? ('?travel_date=' . urlencode($travel_date)) : '';
    header('Location: /seatstack/seats.php' . $qs);
    exit;
}

if (
    !$date_ok
    || $seat_number < 1
    || $seat_number > SEAT_COUNT
    || $destination_id < 1
    || $passenger_name === ''
    || $passenger_phone === ''
) {
    $_SESSION['flash_error'] = 'Invalid booking details. Please check and try again.';
    seats_redirect($date_ok ? $travel_date : '');
}

$user = current_user();
$booked_by = (int) ($user['id'] ?? 0);
if ($booked_by < 1) {
    $_SESSION['flash_error'] = 'Session expired. Please log in again.';
    header('Location: /seatstack/login.php');
    exit;
}

mysqli_begin_transaction($conn);

try {
    $check = mysqli_prepare(
        $conn,
        "SELECT id FROM bookings WHERE travel_date = ? AND seat_number = ? AND status = 'booked' LIMIT 1"
    );
    if (!$check) {
        throw new RuntimeException('Could not check seat availability.');
    }
    mysqli_stmt_bind_param($check, 'si', $travel_date, $seat_number);
    mysqli_stmt_execute($check);
    $existing = mysqli_stmt_get_result($check);
    $taken = mysqli_fetch_assoc($existing);
    mysqli_stmt_close($check);

    if ($taken) {
        mysqli_rollback($conn);
        $_SESSION['flash_error'] = 'Seat already booked';
        seats_redirect($travel_date);
    }

    $dest = mysqli_prepare(
        $conn,
        'SELECT price FROM destinations WHERE id = ? AND is_active = 1 LIMIT 1'
    );
    if (!$dest) {
        throw new RuntimeException('Could not load destination.');
    }
    mysqli_stmt_bind_param($dest, 'i', $destination_id);
    mysqli_stmt_execute($dest);
    $dest_result = mysqli_stmt_get_result($dest);
    $destination = mysqli_fetch_assoc($dest_result);
    mysqli_stmt_close($dest);

    if (!$destination) {
        mysqli_rollback($conn);
        $_SESSION['flash_error'] = 'Destination not found or inactive.';
        seats_redirect($travel_date);
    }

    $price = $destination['price'];
    $status = 'booked';

    $insert = mysqli_prepare(
        $conn,
        'INSERT INTO bookings (travel_date, seat_number, destination_id, passenger_name, passenger_phone, price, status, booked_by)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    if (!$insert) {
        throw new RuntimeException('Could not save booking.');
    }
    mysqli_stmt_bind_param(
        $insert,
        'siissdsi',
        $travel_date,
        $seat_number,
        $destination_id,
        $passenger_name,
        $passenger_phone,
        $price,
        $status,
        $booked_by
    );

    if (!mysqli_stmt_execute($insert)) {
        mysqli_stmt_close($insert);
        throw new RuntimeException('Could not save booking.');
    }

    $booking_id = (int) mysqli_insert_id($conn);
    mysqli_stmt_close($insert);

    mysqli_commit($conn);

    header('Location: /seatstack/ticket.php?id=' . $booking_id);
    exit;
} catch (Throwable $e) {
    mysqli_rollback($conn);
    $_SESSION['flash_error'] = 'Booking failed. Please try again.';
    seats_redirect($travel_date);
}
