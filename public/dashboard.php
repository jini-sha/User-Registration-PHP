<?php include '../includes/header.php'; ?>
<main>
    <p>Welcome to Dashboard!</p>
    <?php if ($isLoggedIn): ?>
        <p>Hello, <?= htmlspecialchars($username) ?>!</p>
    <?php endif; ?>
</main>
<?php include '../includes/footer.php'; ?>
