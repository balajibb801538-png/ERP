<?php

declare(strict_types=1);

function render_header(string $title, string $pageClass = '', array $options = []): void
{
    $flash = get_flash();
    $config = app_config();
    $userRole = $options['role'] ?? null;
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> | <?= e($config['app_name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>">
</head>
<body class="<?= e($pageClass) ?>">
    <div class="app-shell">
        <header class="topbar">
            <a class="brand" href="<?= e(app_url('index.php')) ?>">
                <span class="brand-mark">SJ</span>
                <span>
                    <strong><?= e($config['app_name']) ?></strong>
                    <small>EduNexus Portal</small>
                </span>
            </a>
            <nav class="topnav">
                <a href="<?= e(app_url('index.php')) ?>">Home</a>
                <?php if ($userRole === 'student'): ?>
                    <a href="<?= e(app_url('student-dashboard.php')) ?>">Dashboard</a>
                    <a href="<?= e(app_url('student-profile.php')) ?>">Profile</a>
                    <a href="<?= e(app_url('student-finance.php')) ?>">Finance</a>
                    <a href="<?= e(app_url('logout.php')) ?>">Logout</a>
                <?php elseif ($userRole === 'admin'): ?>
                    <a href="<?= e(app_url('admin-dashboard.php')) ?>">Dashboard</a>
                    <a href="<?= e(app_url('logout.php')) ?>">Logout</a>
                <?php else: ?>
                    <a href="<?= e(app_url('student-login.php')) ?>">Student Login</a>
                    <a href="<?= e(app_url('admin-login.php')) ?>">Admin Login</a>
                <?php endif; ?>
            </nav>
        </header>
        <?php if ($flash): ?>
            <div class="toast toast-<?= e($flash['type']) ?>" data-toast><?= e($flash['message']) ?></div>
        <?php endif; ?>
        <main class="main-content">
    <?php
}

function render_footer(): void
{
    ?>
        </main>
    </div>
    <script src="<?= e(app_url('assets/js/app.js')) ?>"></script>
</body>
</html>
    <?php
}
