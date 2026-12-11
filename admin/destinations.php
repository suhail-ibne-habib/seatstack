<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$destinations = [];
$result = mysqli_query($conn, 'SELECT id, name, price, is_active FROM destinations ORDER BY name');
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $destinations[] = $row;
    }
}

$flash_error = $_SESSION['flash_error'] ?? '';
$flash_success = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_error'], $_SESSION['flash_success']);

$page_title = 'Destinations';
require __DIR__ . '/../includes/header.php';
?>
<?php if ($flash_error !== ''): ?>
    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($flash_error) ?></div>
<?php endif; ?>
<?php if ($flash_success !== ''): ?>
    <div class="alert alert-success" role="alert"><?= htmlspecialchars($flash_success) ?></div>
<?php endif; ?>

<form method="post" action="/seatstack/admin/destination_save.php" class="row g-3 mb-4" style="max-width: 36rem;">
    <div class="col-md-5">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" id="name" name="name" required maxlength="100">
    </div>
    <div class="col-md-4">
        <label for="price" class="form-label">Price</label>
        <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" required>
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">Add destination</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle bg-white">
        <thead class="table-light">
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($destinations) === 0): ?>
                <tr>
                    <td colspan="4" class="text-muted">No destinations yet.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($destinations as $dest): ?>
                    <tr>
                        <td><?= htmlspecialchars($dest['name']) ?></td>
                        <td><?= htmlspecialchars(number_format((float) $dest['price'], 2)) ?></td>
                        <td><?= ((int) $dest['is_active'] === 1) ? 'Yes' : 'No' ?></td>
                        <td>
                            <a class="btn btn-sm btn-outline-secondary" href="/seatstack/admin/destination_edit.php?id=<?= (int) $dest['id'] ?>">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php
require __DIR__ . '/../includes/footer.php';
