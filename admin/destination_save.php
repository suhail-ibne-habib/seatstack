<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /seatstack/admin/destinations.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$name = trim((string) ($_POST['name'] ?? ''));
$price = $_POST['price'] ?? '';
$is_active = isset($_POST['is_active']) ? 1 : 0;

if ($name === '' || !is_numeric($price) || (float) $price < 0) {
    $_SESSION['flash_error'] = 'Name and a valid price are required.';
    if ($id > 0) {
        header('Location: /seatstack/admin/destination_edit.php?id=' . $id);
    } else {
        header('Location: /seatstack/admin/destinations.php');
    }
    exit;
}

$price_value = round((float) $price, 2);

if ($id > 0) {
    $stmt = mysqli_prepare(
        $conn,
        'UPDATE destinations SET name = ?, price = ?, is_active = ? WHERE id = ?'
    );
    if (!$stmt) {
        $_SESSION['flash_error'] = 'Could not update destination.';
        header('Location: /seatstack/admin/destinations.php');
        exit;
    }
    mysqli_stmt_bind_param($stmt, 'sdii', $name, $price_value, $is_active, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if (!$ok) {
        $_SESSION['flash_error'] = 'Could not update destination.';
    } else {
        $_SESSION['flash_success'] = 'Destination updated.';
    }
} else {
    $is_active = 1;
    $stmt = mysqli_prepare(
        $conn,
        'INSERT INTO destinations (name, price, is_active) VALUES (?, ?, ?)'
    );
    if (!$stmt) {
        $_SESSION['flash_error'] = 'Could not add destination.';
        header('Location: /seatstack/admin/destinations.php');
        exit;
    }
    mysqli_stmt_bind_param($stmt, 'sdi', $name, $price_value, $is_active);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if (!$ok) {
        $_SESSION['flash_error'] = 'Could not add destination.';
    } else {
        $_SESSION['flash_success'] = 'Destination added.';
    }
}

header('Location: /seatstack/admin/destinations.php');
exit;
