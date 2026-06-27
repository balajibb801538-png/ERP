<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$pdo = null;
$adminCount = null;

try {
    $pdo = database();
    $adminCount = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
} catch (Throwable $e) {
    $pdo = null;
    $adminCount = null;
}

if ($adminCount !== null && $adminCount > 0) {
    set_flash('info', 'Administrator account is already configured.');
    redirect('admin-login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');
    $securityKey = trim($_POST['security_key'] ?? '');

    if ($pdo === null) {
        set_flash('error', 'Database is not ready. Import the schema first, then reload this page.');
        redirect('setup-admin.php');
    }

    if ($name === '' || $email === '' || $password === '' || $securityKey === '') {
        set_flash('error', 'All fields are required.');
        redirect('setup-admin.php');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash('error', 'Please enter a valid email address.');
        redirect('setup-admin.php');
    }

    if ($password !== $passwordConfirm) {
        set_flash('error', 'Passwords do not match.');
        redirect('setup-admin.php');
    }

    if (strlen($password) < 10) {
        set_flash('error', 'Password must be at least 10 characters.');
        redirect('setup-admin.php');
    }

    if (strlen($securityKey) < 8) {
        set_flash('error', 'Security key must be at least 8 characters.');
        redirect('setup-admin.php');
    }

    $stmt = $pdo->prepare(
        'INSERT INTO admins (name, email, password_hash, security_key) VALUES (:name, :email, :password_hash, :security_key)'
    );
    $stmt->execute([
        'name' => $name,
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'security_key' => $securityKey,
    ]);

    set_flash('success', 'Administrator account created. You can sign in now.');
    redirect('admin-login.php');
}

render_header('Initial Admin Setup');
?>
<section class="auth-wrap">
    <div class="auth-card">
        <div class="auth-side">
            <span class="eyebrow">Initial Setup</span>
            <h1>Create the first administrator.</h1>
            <p>This setup page is only available when there are no admins in the database.</p>
            <div class="muted-box" style="margin-top: 16px;">
                Tip: After creating the first admin, you can remove or restrict access to <strong>setup-admin.php</strong>.
            </div>
        </div>
        <div class="auth-form">
            <h2 class="section-title">Create Admin</h2>
            <p class="subtle">Choose strong credentials and keep the security key private.</p>

            <?php if ($adminCount === null): ?>
                <div class="muted-box" style="margin-bottom: 16px;">
                    Database not initialized yet. Import <strong>database/schema.sql</strong> in phpMyAdmin, then reload.
                </div>
            <?php endif; ?>

            <form method="post" class="form-grid">
                <div class="field">
                    <label for="name">Name</label>
                    <input id="name" name="name" placeholder="Administrator name" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" placeholder="name@example.com" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="At least 10 characters" required>
                </div>
                <div class="field">
                    <label for="password_confirm">Confirm Password</label>
                    <input id="password_confirm" name="password_confirm" type="password" placeholder="Re-enter password" required>
                </div>
                <div class="field">
                    <label for="security_key">Security Key</label>
                    <input id="security_key" name="security_key" placeholder="Enter a security key" required>
                </div>
                <button class="btn" type="submit">Create Administrator</button>
                <a class="btn-ghost" href="<?= e(app_url('index.php')) ?>">Back to Home</a>
            </form>
        </div>
    </div>
</section>
<?php render_footer(); ?>

