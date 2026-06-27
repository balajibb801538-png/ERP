<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

require_admin();

$pdo = database();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_student') {
    $studentCode = trim($_POST['student_code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

    if ($studentCode !== '' && $name !== '' && $email !== '' && $password !== '') {
        if ($password !== $passwordConfirm) {
            set_flash('error', 'Passwords do not match.');
            redirect('admin-dashboard.php#add-student');
        }

        if (strlen($password) < 8) {
            set_flash('error', 'Password must be at least 8 characters.');
            redirect('admin-dashboard.php#add-student');
        }

        $stmt = $pdo->prepare(
            'INSERT INTO students
                (student_code, name, email, password_hash, department, year_level, semester, attendance, fee_status, total_fee, paid_fee, effort_level, participation_level, gpa)
             VALUES
                (:student_code, :name, :email, :password_hash, :department, :year_level, :semester, :attendance, :fee_status, :total_fee, :paid_fee, :effort_level, :participation_level, :gpa)'
        );
        $stmt->execute([
            'student_code' => $studentCode,
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'department' => 'BCA',
            'year_level' => 'I Year',
            'semester' => 'I',
            'attendance' => 0,
            'fee_status' => 'Pending',
            'total_fee' => 54000,
            'paid_fee' => 0,
            'effort_level' => 'Medium',
            'participation_level' => 'Medium',
            'gpa' => 0,
        ]);
        set_flash('success', 'New student enrolled successfully.');
    } else {
        set_flash('error', 'Student code, name, email, and password are required.');
    }

    redirect('admin-dashboard.php');
}

$search = trim($_GET['search'] ?? '');
$feeFilter = trim($_GET['fee_status'] ?? '');
$sql = 'SELECT s.*, (SELECT AVG(marks) FROM subjects sub WHERE sub.student_id = s.id) AS average_marks FROM students s WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (s.name LIKE :search OR s.student_code LIKE :search OR s.email LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

if ($feeFilter !== '') {
    $sql .= ' AND s.fee_status = :fee_status';
    $params['fee_status'] = $feeFilter;
}

$sql .= ' ORDER BY s.name';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$metrics = $pdo->query(
    'SELECT
        COUNT(*) AS total_students,
        AVG(attendance) AS avg_attendance,
        AVG(gpa) AS avg_gpa,
        SUM(CASE WHEN fee_status = "Overdue" THEN 1 ELSE 0 END) AS overdue_count
     FROM students'
)->fetch();

render_header('Admin Dashboard', '', ['role' => 'admin']);
?>
<section class="page-title">
    <div>
        <h1>Administrator Console</h1>
        <p>Institution-wide student registry, performance tracking, and finance oversight.</p>
    </div>
    <a class="btn-secondary" href="#add-student">Add Student</a>
</section>

<section class="dashboard-grid">
    <div class="metric-card span-3">
        <span class="metric-label">Total Students</span>
        <div class="metric-value"><?= e((string) $metrics['total_students']) ?></div>
    </div>
    <div class="metric-card span-3">
        <span class="metric-label">Average Attendance</span>
        <div class="metric-value"><?= e(number_format((float) $metrics['avg_attendance'], 0)) ?>%</div>
    </div>
    <div class="metric-card span-3">
        <span class="metric-label">Average GPA</span>
        <div class="metric-value"><?= e(number_format((float) $metrics['avg_gpa'], 2)) ?></div>
    </div>
    <div class="metric-card span-3">
        <span class="metric-label">Overdue Fee Cases</span>
        <div class="metric-value"><?= e((string) $metrics['overdue_count']) ?></div>
    </div>

    <div class="table-card span-8">
        <div class="card-head">
            <div>
                <h3>Student Registry</h3>
                <div class="table-meta">Search by name, ID, or email and filter by fee status.</div>
            </div>
        </div>
        <form method="get" class="search-row" style="margin-bottom: 16px;">
            <input name="search" value="<?= e($search) ?>" placeholder="Search student name, ID, email">
            <select name="fee_status">
                <option value="">All Fee Statuses</option>
                <option value="Paid" <?= $feeFilter === 'Paid' ? 'selected' : '' ?>>Paid</option>
                <option value="Pending" <?= $feeFilter === 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Overdue" <?= $feeFilter === 'Overdue' ? 'selected' : '' ?>>Overdue</option>
            </select>
            <button class="btn" type="submit">Apply</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>ID</th>
                        <th>Attendance</th>
                        <th>GPA</th>
                        <th>Fee Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><strong><?= e($student['name']) ?></strong><br><span class="subtle"><?= e($student['email']) ?></span></td>
                            <td><?= e($student['student_code']) ?></td>
                            <td><?= e(number_format((float) $student['attendance'], 0)) ?>%</td>
                            <td><?= e(number_format((float) $student['gpa'], 2)) ?></td>
                            <td><span class="badge <?= e(fee_badge_class($student['fee_status'])) ?>"><?= e($student['fee_status']) ?></span></td>
                            <td><a class="btn-ghost" href="<?= e(app_url('admin-student.php?id=' . $student['id'])) ?>">View Details</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card span-4" id="add-student">
        <div class="card-head">
            <h3>Add Student</h3>
            <span class="chip">Interactive dialog-style form</span>
        </div>
        <form method="post" class="form-grid">
            <input type="hidden" name="action" value="add_student">
            <div class="field">
                <label for="student_code">Student ID</label>
                <input id="student_code" name="student_code" placeholder="a23cada30" required>
            </div>
            <div class="field">
                <label for="name">Student Name</label>
                <input id="name" name="name" placeholder="Enter full name" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" placeholder="student@sjctni.edu.in" required>
            </div>
            <div class="field">
                <label for="password">Initial Password</label>
                <input id="password" name="password" type="password" placeholder="At least 8 characters" required>
            </div>
            <div class="field">
                <label for="password_confirm">Confirm Password</label>
                <input id="password_confirm" name="password_confirm" type="password" placeholder="Re-enter password" required>
            </div>
            <button class="btn" type="submit">Enroll Student</button>
        </form>
        <p class="helper">Set an initial password for the student and starter academic settings will be applied automatically.</p>
    </div>
</section>
<?php render_footer(); ?>
