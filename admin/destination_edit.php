<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$id = (int) ($_GET['id'] ?? 0);
$destination = null;

if ($id > 0) {
    $stmt = mysqli_prepare(
        $conn,
        'SELECT id, name, price, is_active FROM destinations WHERE id = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $destination = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($stmt);
}

if (!$destination) {
    $_SESSION['flash_error'] = 'Destination not found.';
    header('Location: /seatstack/admin/destinations.php');
    exit;
}

$page_title = 'Edit destination';
require __DIR__ . '/../includes/header.php';
?>
<form method="post" action="/seatstack/admin/destination_save.php" class="row g-3" style="max-width: 28rem;">
    <input type="hidden" name="id" value="<?= (int) $destination['id'] ?>">

    <div class="col-12">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($destination['name']) ?>" required maxlength="100">
    </div>

    <div class="col-12">
        <label for="price" class="form-label">Price</label>
        <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" value="<?= htmlspecialchars($destination['price']) ?>" required>
    </div>

    <div class="col-12">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= ((int) $destination['is_active'] === 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Save changes</button>
        <a href="/seatstack/admin/destinations.php" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
<?php
require __DIR__ . '/../includes/footer.php';
