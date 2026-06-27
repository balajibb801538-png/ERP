<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

$adminCount = null;
try {
    $adminCount = (int) database()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
} catch (Throwable $e) {
    $adminCount = null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $securityKey = trim($_POST['security_key'] ?? '');

    $stmt = database()->prepare('SELECT id, password_hash, security_key FROM admins WHERE email = :email');
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash']) && hash_equals($admin['security_key'], $securityKey)) {
        $_SESSION = [];
        $_SESSION['admin_id'] = (int) $admin['id'];
        set_flash('success', 'Administrator login successful.');
        redirect('admin-dashboard.php');
    }

    set_flash('error', 'Invalid administrator credentials.');
    redirect('admin-login.php');
}

render_header('Admin Login');
?>
<section class="auth-wrap">
    <div class="auth-card">
        <div class="auth-side">
            <span class="eyebrow">Administrator Console</span>
            <h1>Manage student outcomes with confidence.</h1>
            <p>Access institution-wide metrics, student records, finance details, and the AI academic advisor from one responsive dashboard.</p>
        </div>
        <div class="auth-form">
            <h2 class="section-title">Admin Sign In</h2>
            <p class="subtle">Use your administrator email, password, and security key.</p>
            <?php if ($adminCount === 0): ?>
                <div class="muted-box" style="margin-bottom: 16px;">
                    No administrator account is configured yet.
                    <a href="<?= e(app_url('setup-admin.php')) ?>">Create the first admin</a>.
                </div>
            <?php endif; ?>
            <form method="post" class="form-grid">
                <div class="field">
                    <label for="email">Administrator Email</label>
                    <input id="email" name="email" type="email" placeholder="name@example.com" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Enter password" required>
                </div>
                <div class="field">
                    <label for="security_key">Security Key</label>
                    <input id="security_key" name="security_key" placeholder="Enter security key" required>
                </div>
                <button class="btn" type="submit">Login to Admin Console</button>
                <a class="btn-ghost" href="<?= e(app_url('index.php')) ?>">Back to Home</a>
            </form>
        </div>
    </div>
</section>
<?php render_footer(); ?>
