<?php $title = 'Log in'; ?>
<?php require __DIR__ . '/../partials/header.php'; ?>

<h1>Log in</h1>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="/login">
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($email ?? '') ?>" autocomplete="username" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" autocomplete="current-password" required>
    </div>

    <button type="submit" class="btn btn-primary">Log in</button>
</form>

<?php require __DIR__ . '/../partials/footer.php'; ?>