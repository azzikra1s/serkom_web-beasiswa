<?php if(isset($_SESSION['flash'])): ?>
    <div class="p-4 mb-4 text-sm text-white bg-<?php echo $_SESSION['flash']['type']; ?>-500">
        <?php echo $_SESSION['flash']['message']; ?>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
