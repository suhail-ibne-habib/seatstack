<?php
$page_title = $page_title ?? 'SeatStack';
$logged_in = function_exists('is_logged_in') && is_logged_in();
$user = $logged_in ? current_user() : null;
$current_script = basename($_SERVER['SCRIPT_NAME'] ?? '');
$script_name = $_SERVER['SCRIPT_NAME'] ?? '';
$is_admin_area = strpos($script_name, '/admin/') !== false;

function nav_active(string $script, string $current): string
{
    return $script === $current ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($page_title) ?> | SeatStack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="/seatstack/assets/css/app.css" rel="stylesheet">
</head>
<body class="app-body<?= $logged_in ? '' : ' app-body--guest' ?>">
<?php if ($logged_in): ?>
<div class="app-shell">
    <aside class="app-sidebar" id="appSidebar">
        <div class="app-sidebar-brand">
            <a href="/seatstack/dashboard.php">SeatStack</a>
            <span class="app-sidebar-tag">Dhaka counter</span>
        </div>

        <nav class="app-sidebar-nav">
            <a class="app-nav-link<?= nav_active('dashboard.php', $current_script) ?>" href="/seatstack/dashboard.php">Dashboard</a>
            <a class="app-nav-link<?= in_array($current_script, ['book.php', 'seats.php', 'ticket.php'], true) ? ' active' : '' ?>" href="/seatstack/book.php">Book seats</a>
            <?php if (($user['role'] ?? '') === 'admin'): ?>
                <div class="app-nav-section">Admin</div>
                <a class="app-nav-link<?= ($is_admin_area && strpos($current_script, 'destination') === 0) || $current_script === 'destinations.php' ? ' active' : '' ?>" href="/seatstack/admin/destinations.php">Destinations</a>
                <a class="app-nav-link<?= ($is_admin_area && strpos($current_script, 'booking') === 0) || $current_script === 'bookings.php' ? ' active' : '' ?>" href="/seatstack/admin/bookings.php">Bookings</a>
            <?php endif; ?>
        </nav>

        <div class="app-sidebar-footer">
            <div class="app-user">
                <div class="app-user-name"><?= htmlspecialchars($user['name'] ?? '') ?></div>
                <div class="app-user-role"><?= htmlspecialchars($user['role'] ?? '') ?></div>
            </div>
            <a class="app-nav-link app-nav-link--logout" href="/seatstack/logout.php">Logout</a>
        </div>
    </aside>

    <div class="app-main">
        <header class="app-topbar">
            <button type="button" class="btn btn-outline-secondary btn-sm app-sidebar-toggle" id="sidebarToggle" aria-controls="appSidebar" aria-expanded="false" aria-label="Toggle sidebar">
                Menu
            </button>
            <h1 class="app-topbar-title h5 mb-0"><?= htmlspecialchars($page_title) ?></h1>
        </header>
        <main class="app-content">
<?php else: ?>
<main class="app-content app-content--guest">
<?php endif; ?>
