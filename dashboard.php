<?php

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

$user = current_user();
$page_title = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<p class="mb-2">
    Welcome, <?= htmlspecialchars($user['name'] ?? '') ?>
    (<?= htmlspecialchars($user['role'] ?? '') ?>).
</p>
<p class="text-muted mb-4">From city is always <?= htmlspecialchars(FROM_CITY) ?>. Use the sidebar to book seats<?= ($user['role'] ?? '') === 'admin' ? ' or manage destinations and bookings' : '' ?>.</p>
<?php
require __DIR__ . '/includes/footer.php';
