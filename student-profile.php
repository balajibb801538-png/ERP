<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

require_student();
$student = student_summary(database(), current_student_id());

render_header('Student Profile', '', ['role' => 'student']);
?>
<section class="page-title">
    <div>
        <h1>Profile Management</h1>
        <p>Personal academic and enrollment information for <?= e($student['name']) ?>.</p>
    </div>
</section>

<section>
    <div class="card">
        <div class="card-head"><h3>Enrollment Details</h3></div>
        <div class="form-grid">
            <div class="muted-box"><strong>Student ID</strong><br><?= e($student['student_code']) ?></div>
            <div class="muted-box"><strong>Email</strong><br><?= e($student['email']) ?></div>
            <div class="muted-box"><strong>Department</strong><br><?= e($student['department']) ?></div>
            <div class="muted-box"><strong>Year / Semester</strong><br><?= e($student['year_level']) ?> / <?= e($student['semester']) ?></div>
        </div>
    </div>
</section>
<?php render_footer(); ?>
