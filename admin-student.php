<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

require_admin();

$pdo = database();
$studentId = (int) ($_GET['id'] ?? $_POST['student_id'] ?? 0);
if ($studentId <= 0) {
    set_flash('error', 'Student record not found.');
    redirect('admin-dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_student') {
    $update = $pdo->prepare(
        'UPDATE students SET
            attendance = :attendance,
            effort_level = :effort_level,
            participation_level = :participation_level,
            paid_fee = :paid_fee,
            total_fee = :total_fee,
            fee_status = :fee_status
         WHERE id = :id'
    );
    $update->execute([
        'attendance' => (float) ($_POST['attendance'] ?? 0),
        'effort_level' => $_POST['effort_level'] ?? 'Medium',
        'participation_level' => $_POST['participation_level'] ?? 'Medium',
        'paid_fee' => (float) ($_POST['paid_fee'] ?? 0),
        'total_fee' => (float) ($_POST['total_fee'] ?? 0),
        'fee_status' => $_POST['fee_status'] ?? 'Pending',
        'id' => $studentId,
    ]);

    $subjectIds = $_POST['subject_id'] ?? [];
    $marksList = $_POST['marks'] ?? [];

    foreach ($subjectIds as $index => $subjectId) {
        $marks = (float) ($marksList[$index] ?? 0);
        $stmt = $pdo->prepare('UPDATE subjects SET marks = :marks, grade = :grade WHERE id = :id AND student_id = :student_id');
        $stmt->execute([
            'marks' => $marks,
            'grade' => grade_from_marks($marks),
            'id' => (int) $subjectId,
            'student_id' => $studentId,
        ]);
    }

    recalculate_gpa($pdo, $studentId);
    set_flash('success', 'Student data updated successfully.');
    redirect('admin-student.php?id=' . $studentId);
}

$student = student_summary($pdo, $studentId);
if (!$student) {
    set_flash('error', 'Student record not found.');
    redirect('admin-dashboard.php');
}

$subjectsStmt = $pdo->prepare('SELECT * FROM subjects WHERE student_id = :student_id ORDER BY subject_code');
$subjectsStmt->execute(['student_id' => $studentId]);
$subjects = $subjectsStmt->fetchAll();

$transactionsStmt = $pdo->prepare('SELECT * FROM transactions WHERE student_id = :student_id ORDER BY transaction_date DESC');
$transactionsStmt->execute(['student_id' => $studentId]);
$transactions = $transactionsStmt->fetchAll();

render_header('Student Detail Management', '', ['role' => 'admin']);
?>
<section class="page-title">
    <div>
        <h1><?= e($student['name']) ?> • Detail Management</h1>
        <p><?= e($student['student_code']) ?> • <?= e($student['department']) ?> • <?= e($student['year_level']) ?></p>
    </div>
    <div class="button-row">
        <button class="btn-secondary" type="button" data-edit-toggle><span data-edit-label>Edit Student Data</span></button>
        <a class="btn-ghost" href="<?= e(app_url('admin-dashboard.php')) ?>">Back to Dashboard</a>
    </div>
</section>

<section class="dashboard-grid">
    <div class="metric-card span-3">
        <span class="metric-label">Current GPA</span>
        <div class="metric-value"><?= e(number_format((float) $student['gpa'], 2)) ?></div>
    </div>
    <div class="metric-card span-3">
        <span class="metric-label">Attendance</span>
        <div class="metric-value"><?= e(number_format((float) $student['attendance'], 0)) ?>%</div>
    </div>
    <div class="metric-card span-3">
        <span class="metric-label">Paid Fees</span>
        <div class="metric-value">Rs. <?= e(number_format((float) $student['paid_fee'])) ?></div>
    </div>
    <div class="metric-card span-3">
        <span class="metric-label">Balance</span>
        <div class="metric-value">Rs. <?= e(number_format((float) $student['balance_fee'])) ?></div>
    </div>

    <div class="table-card span-8 edit-locked" data-edit-container>
        <div class="card-head">
            <div>
                <h3>Global Edit Mode</h3>
                <div class="table-meta">Unlock the form to update academic, behavioral, attendance, and finance details.</div>
            </div>
            <span class="badge <?= e(fee_badge_class($student['fee_status'])) ?>"><?= e($student['fee_status']) ?></span>
        </div>

        <form method="post" class="form-grid">
            <input type="hidden" name="action" value="save_student">
            <input type="hidden" name="student_id" value="<?= e((string) $studentId) ?>">

            <div class="inline-stats">
                <div class="field editable">
                    <label for="attendance">Attendance %</label>
                    <input id="attendance" name="attendance" type="number" min="0" max="100" step="0.1" value="<?= e((string) $student['attendance']) ?>">
                </div>
                <div class="field editable">
                    <label for="effort_level">Effort Level</label>
                    <select id="effort_level" name="effort_level">
                        <?php foreach (['Low', 'Medium', 'High'] as $level): ?>
                            <option value="<?= e($level) ?>" <?= $student['effort_level'] === $level ? 'selected' : '' ?>><?= e($level) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field editable">
                    <label for="participation_level">Participation</label>
                    <select id="participation_level" name="participation_level">
                        <?php foreach (['Low', 'Medium', 'High'] as $level): ?>
                            <option value="<?= e($level) ?>" <?= $student['participation_level'] === $level ? 'selected' : '' ?>><?= e($level) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="inline-stats">
                <div class="field editable">
                    <label for="total_fee">Total Fee</label>
                    <input id="total_fee" name="total_fee" type="number" min="0" step="0.01" value="<?= e((string) $student['total_fee']) ?>">
                </div>
                <div class="field editable">
                    <label for="paid_fee">Paid Fee</label>
                    <input id="paid_fee" name="paid_fee" type="number" min="0" step="0.01" value="<?= e((string) $student['paid_fee']) ?>">
                </div>
                <div class="field editable">
                    <label for="fee_status">Fee Status</label>
                    <select id="fee_status" name="fee_status">
                        <?php foreach (['Paid', 'Pending', 'Overdue'] as $status): ?>
                            <option value="<?= e($status) ?>" <?= $student['fee_status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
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
                                <td>
                                    <?= e($subject['subject_code']) ?>
                                    <input type="hidden" name="subject_id[]" value="<?= e((string) $subject['id']) ?>">
                                </td>
                                <td><?= e($subject['subject_name']) ?></td>
                                <td><?= e((string) $subject['credits']) ?></td>
                                <td class="editable"><input name="marks[]" type="number" min="0" max="100" step="0.1" value="<?= e((string) $subject['marks']) ?>"></td>
                                <td><span class="chip"><?= e($subject['grade']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <button class="btn" type="submit">Save Student Changes</button>
        </form>
    </div>

    <div class="card span-4">
        <div class="card-head"><h3>Financial Overview</h3></div>
        <div class="receipt-list">
            <?php foreach ($transactions as $transaction): ?>
                <div class="receipt-item">
                    <strong>Rs. <?= e(number_format((float) $transaction['amount'])) ?></strong>
                    <div class="subtle"><?= e($transaction['transaction_date']) ?> • <?= e($transaction['method']) ?> • <?= e($transaction['status']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="insight-card span-12">
        <div class="card-head">
            <div>
                <h3>AI Academic Advisor</h3>
                <div class="table-meta">Generate academic remarks, recommendations, and a study plan from current student metrics.</div>
            </div>
        </div>

        <div class="dashboard-grid">
            <form class="card span-5 form-grid" action="<?= e(app_url('api/ai-insight.php')) ?>" method="post" data-ai-form>
                <div class="field">
                    <label for="marks">Average Marks</label>
                    <input id="marks" name="marks" type="number" min="0" max="100" step="0.1" value="<?= e(number_format((float) $student['average_marks'], 1, '.', '')) ?>" required>
                </div>
                <div class="field">
                    <label for="attendance_ai">Attendance</label>
                    <input id="attendance_ai" name="attendance" type="number" min="0" max="100" step="0.1" value="<?= e((string) $student['attendance']) ?>" required>
                </div>
                <div class="field">
                    <label for="effort_ai">Effort Level</label>
                    <select id="effort_ai" name="effort">
                        <?php foreach (['Low', 'Medium', 'High'] as $level): ?>
                            <option value="<?= e($level) ?>" <?= $student['effort_level'] === $level ? 'selected' : '' ?>><?= e($level) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="participation_ai">Participation Level</label>
                    <select id="participation_ai" name="participation">
                        <?php foreach (['Low', 'Medium', 'High'] as $level): ?>
                            <option value="<?= e($level) ?>" <?= $student['participation_level'] === $level ? 'selected' : '' ?>><?= e($level) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="fee_status_ai">Fee Status</label>
                    <select id="fee_status_ai" name="fee_status">
                        <?php foreach (['Paid', 'Pending', 'Overdue'] as $status): ?>
                            <option value="<?= e($status) ?>" <?= $student['fee_status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="btn" type="submit">Generate AI Insight</button>
            </form>

            <div class="card span-7" data-ai-result>
                <div class="empty-state">AI insights will appear here after generation.</div>
            </div>
        </div>
    </div>
</section>
<?php render_footer(); ?>
