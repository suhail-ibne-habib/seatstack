<?php
$logged_in = function_exists('is_logged_in') && is_logged_in();
?>
</main>
<?php if ($logged_in): ?>
        <footer class="app-footer">
            SeatStack — Dhaka bus counter
        </footer>
    </div>
</div>
<div class="app-sidebar-backdrop" id="sidebarBackdrop" hidden></div>
<?php else: ?>
<footer class="app-footer app-footer--guest">
    SeatStack — Dhaka bus counter
</footer>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<?php if ($logged_in): ?>
<script>
(function () {
    var shell = document.querySelector('.app-shell');
    var toggle = document.getElementById('sidebarToggle');
    var backdrop = document.getElementById('sidebarBackdrop');
    if (!shell || !toggle) return;

    function setOpen(open) {
        shell.classList.toggle('sidebar-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (backdrop) backdrop.hidden = !open;
    }

    toggle.addEventListener('click', function () {
        setOpen(!shell.classList.contains('sidebar-open'));
    });
    if (backdrop) {
        backdrop.addEventListener('click', function () { setOpen(false); });
    }
})();
</script>
<?php endif; ?>
</body>
</html>
