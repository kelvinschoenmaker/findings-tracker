<?php require __DIR__ . '/../partials/header.php'; ?>

<h1><?= htmlspecialchars($title) ?></h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger" role="alert">
        <?php foreach ($errors as $error): ?>
            <p class="mb-0"><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($action) ?>">
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" id="title" name="title" class="form-control" maxlength="150" value="<?= htmlspecialchars($finding->title ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" class="form-control" rows="4" required><?= htmlspecialchars($finding->description ?? '') ?></textarea>
    </div>

    <div class="mb-3">
        <label for="severity" class="form-label">Severity</label>
        <select id="severity" name="severity" class="form-select" required>
            <?php foreach (['critical', 'high', 'medium', 'low'] as $severity): ?>
                <option value="<?= $severity ?>" <?= ($finding->severity ?? '') === $severity ? 'selected' : '' ?>><?= ucfirst($severity) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label for="asset_id" class="form-label">Asset</label>
        <select id="asset_id" name="asset_id" class="form-select" required>
            <?php foreach ($assets as $asset): ?>
                <option value="<?= $asset->id ?>" <?= ($finding->asset_id ?? null) === $asset->id ? 'selected' : '' ?>><?= htmlspecialchars($asset->name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
</form>

<?php require __DIR__ . '/../partials/footer.php'; ?>