</main>
<footer>
    <div class="container py-3">
        <small class="text-muted">
            Meu Site @ <?= date('Y') ?>
        </small>
    </div>
</footer>
<?php if($withWidget): ?>
    <?php require __DIR__.'/poll_widget.php'; ?>
<?php endif; ?>
</body>
</html>