<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$config = app_config();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduNexus Portal | <?= e($config['app_name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>">
</head>
<body class="landing-page">
    <?php if ($flash): ?>
        <div class="toast toast-<?= e($flash['type']) ?>" data-toast><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <header class="landing-topbar">
        <a class="landing-brand" href="<?= e(app_url('index.php')) ?>">
            <span class="landing-brand-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3 2 8l10 5 8-4v6h2V8L12 3Zm-6.8 8.4V15c0 1.3 3 3 6.8 3s6.8-1.7 6.8-3v-3.6L12 15l-6.8-3.6Z" fill="currentColor"/>
                </svg>
            </span>
            <span>St. Joseph's College</span>
        </a>
    </header>

    <main class="landing-main">
        <section class="landing-hero">
            <div class="landing-hero-overlay"></div>
            <div class="landing-hero-content">
                <h1>SJC ERP ADMIN</h1>
                <div class="landing-hero-tagline">உழைப்பே உயர்வு தரும் / Hard Work Conquers All</div>
                <p>
                    St. Joseph's College of Arts &amp; Science (Autonomous), Cuddalore.
                    A professional academic management platform for the next generation of students and administrators.
                </p>
            </div>
        </section>

        <section class="landing-portals">
            <article class="landing-card">
                <div class="landing-card-icon violet">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm0 2c-3.3 0-6 2-6 4.5V20h12v-1.5C18 16 15.3 14 12 14Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h2>Student Portal</h2>
                <p>View marks, attendance, and fee details.</p>
                <a class="landing-btn landing-btn-violet" href="<?= e(app_url('student-login.php')) ?>">Access Portal <span>→</span></a>
            </article>

            <article class="landing-card">
                <div class="landing-card-icon blue">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3 5 6v5c0 5 3.4 8.7 7 10 3.6-1.3 7-5 7-10V6l-7-3Zm0 5a2 2 0 1 1-2 2 2 2 0 0 1 2-2Zm3 8H9v-1a3 3 0 0 1 6 0Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h2>Admin Control</h2>
                <p>Manage student data and academic insights.</p>
                <a class="landing-btn landing-btn-blue" href="<?= e(app_url('admin-login.php')) ?>">Administrator Login <span>→</span></a>
            </article>
        </section>
    </main>

    <footer class="landing-footer">
        <div class="landing-divider"></div>
        <p>&copy; 2024 St. Joseph's College of Arts &amp; Science (Autonomous), Cuddalore. Professional Academic Management Platform.</p>
    </footer>

    <script src="<?= e(app_url('assets/js/app.js')) ?>"></script>
</body>
</html>
