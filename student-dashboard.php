<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

require_student();

$student = student_summary(database(), current_student_id());
$subjectsStmt = database()->prepare('SELECT * FROM subjects WHERE student_id = :student_id ORDER BY subject_code');
$subjectsStmt->execute(['student_id' => current_student_id()]);
$subjects = $subjectsStmt->fetchAll();

render_header('Student Dashboard', '', ['role' => 'student']);
?>
<section class="page-title">
    <div>
        <h1>Welcome back, <?= e($student['name']) ?></h1>
        <p><?= e($student['department']) ?> • <?= e($student['year_level']) ?> • Semester <?= e($student['semester']) ?></p>
    </div>
    <span class="badge <?= e(fee_badge_class($student['fee_status'])) ?>"><?= e($student['fee_status']) ?> Fee Status</span>
</section>

<section class="dashboard-grid">
    <div class="metric-card span-4">
        <span class="metric-label">Current GPA</span>
        <div class="metric-value"><?= e(number_format((float) $student['gpa'], 2)) ?></div>
        <div class="subtle">Average marks: <?= e(number_format((float) $student['average_marks'], 1)) ?>%</div>
    </div>
    <div class="metric-card span-4">
        <span class="metric-label">Attendance</span>
        <div class="metric-value"><?= e(number_format((float) $student['attendance'], 0)) ?>%</div>
        <div class="progress"><span style="width: <?= e((string) $student['attendance']) ?>%"></span></div>
    </div>
    <div class="metric-card span-4">
        <span class="metric-label">Fees Paid</span>
        <div class="metric-value">Rs. <?= e(number_format((float) $student['paid_fee'])) ?></div>
        <div class="subtle">Balance: Rs. <?= e(number_format((float) $student['balance_fee'])) ?></div>
    </div>

    <div class="table-card span-8">
        <div class="card-head">
            <h3>Academic Performance</h3>
            <span class="chip"><?= count($subjects) ?> Subjects</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Subject</th>
                        <th>Credits</th>
                        <th>Marks</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subjects as $subject): ?>
                        <tr>
                            <td><?= e($subject['subject_code']) ?></td>
                            <td><?= e($subject['subject_name']) ?></td>
                            <td><?= e((string) $subject['credits']) ?></td>
                            <td><?= e(number_format((float) $subject['marks'], 0)) ?></td>
                            <td><span class="chip"><?= e($subject['grade']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card span-4">
        <div class="card-head"><h3>Student Snapshot</h3></div>
        <div class="inline-stats">
            <div class="stat-card">
                <span class="metric-label">Effort</span>
                <strong><?= e($student['effort_level']) ?></strong>
            </div>
            <div class="stat-card">
                <span class="metric-label">Participation</span>
                <strong><?= e($student['participation_level']) ?></strong>
            </div>
            <div class="stat-card">
                <span class="metric-label">Transactions</span>
                <strong><?= e((string) $student['transaction_count']) ?></strong>
            </div>
        </div>
        <div class="muted-box" style="margin-top: 16px;">Academic records shown here are mock records for the demo ERP experience.</div>
    </div>
</section>
<?php render_footer(); ?>
