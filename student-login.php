<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentCode = trim($_POST['student_code'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = database()->prepare('SELECT id, password_hash FROM students WHERE student_code = :student_code');
    $stmt->execute(['student_code' => $studentCode]);
    $student = $stmt->fetch();

    if ($student && password_verify($password, $student['password_hash'])) {
        $_SESSION = [];
        $_SESSION['student_id'] = (int) $student['id'];
        set_flash('success', 'Student login successful.');
        redirect('student-dashboard.php');
    }

    set_flash('error', 'Invalid student ID or password.');
    redirect('student-login.php');
}

render_header('Student Login');
?>
<section class="auth-wrap">
    <div class="auth-card">
        <div class="auth-side">
            <span class="eyebrow">Student Portal</span>
            <h1>Track marks, attendance, and fees with clarity.</h1>
            <p>Sign in to view academic records, attendance progress, fee payments, and your enrollment profile in one unified portal.</p>
        </div>
        <div class="auth-form">
            <h2 class="section-title">Student Sign In</h2>
            <p class="subtle">Use your student user ID and password.</p>
            <form method="post" class="form-grid">
                <div class="field">
                    <label for="student_code">Student User ID</label>
                    <input id="student_code" name="student_code" placeholder="Enter your student ID" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Enter password" required>
                </div>
                <button class="btn" type="submit">Login to Student Portal</button>
                <a class="btn-ghost" href="<?= e(app_url('index.php')) ?>">Back to Home</a>
            </form>
        </div>
    </div>
</section>
<?php render_footer(); ?>
