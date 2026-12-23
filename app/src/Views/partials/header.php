<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar bg-body-tertiary border-bottom">
        <div class="container">
            <a href="/findings" class="navbar-brand">Findings Tracker</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <?php else: ?>
                <a href="/login">Log in</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="container py-4">