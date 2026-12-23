<?php $title = 'Findings'; ?>
<?php require __DIR__ . '/../partials/header.php'; ?>
    <h1>Findings</h1>

<table class="table table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Asset</th>
                <th>Assigned to</th>
                <th>Severity</th>
                <th>Status</th>
                <th>Deadline</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($findings as $finding): ?>
                <tr>
                    <td><?= htmlspecialchars($finding->title) ?></td>
                    <td><?= htmlspecialchars($finding->asset_name) ?></td>
                    <td><?= htmlspecialchars($finding->assignee_name ?? 'Unassigned') ?></td>
                    <td><?= htmlspecialchars($finding->severity) ?></td>
                    <td><?= htmlspecialchars($finding->status) ?></td>
                    <td><?= htmlspecialchars($finding->deadline) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php require __DIR__ . '/../partials/footer.php'; ?>