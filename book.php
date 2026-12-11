<?php

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

$flash_error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);

$page_title = 'Select travel date';
require __DIR__ . '/includes/header.php';

$today = date('Y-m-d');
?>
<?php if ($flash_error !== ''): ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($flash_error) ?>
    </div>
<?php endif; ?>
<p class="mb-4">
    From <strong><?= htmlspecialchars(FROM_CITY) ?></strong> — one bus per day — seats shared.
</p>

<form method="get" action="/seatstack/seats.php" class="row g-3" style="max-width: 24rem;">
    <div class="col-12">
        <label for="travel_date" class="form-label">Travel date</label>
        <input type="date" class="form-control" id="travel_date" name="travel_date" min="<?= htmlspecialchars($today) ?>" required>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Show seats</button>
    </div>
</form>
<?php
require __DIR__ . '/includes/footer.php';
