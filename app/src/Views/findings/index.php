<?php
$title = 'Findings';
$severityColors = [
    'critical' => 'text-bg-danger',
    'high' => 'text-bg-warning',
    'medium' => 'text-bg-info',
    'low' => 'text-bg-secondary',
];
?>
<?php require __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Findings</h1>
    <a href="/findings/create" class="btn btn-primary">Add finding</a>
</div>

<table class="table table-striped align-middle">
    <thead>
        <tr>
            <th>Title</th>
            <th>Asset</th>
            <th>Assigned to</th>
            <th>Severity</th>
            <th>Status</th>
            <th>Deadline</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($findings as $finding): ?>
            <tr>
                <td><?= htmlspecialchars($finding->title) ?></td>
                <td><?= htmlspecialchars($finding->asset_name) ?></td>
                <td><?= htmlspecialchars($finding->assignee_name ?? 'Unassigned') ?></td>
                <td>
                    <span class="badge <?= $severityColors[$finding->severity] ?>"><?= ucfirst($finding->severity) ?></span>
                </td>
                <td><?= ucfirst(str_replace('_', ' ', $finding->status)) ?></td>
                <td><?= htmlspecialchars($finding->deadline) ?></td>
                <td>
                    <a href="/findings/<?= $finding->id ?>/edit" class="btn btn-sm btn-outline-primary">
                        Edit<span class="visually-hidden"> <?= htmlspecialchars($finding->title) ?></span>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../partials/footer.php'; ?>