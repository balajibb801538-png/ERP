<?php

declare(strict_types=1);

function current_student_id(): ?int
{
    return isset($_SESSION['student_id']) ? (int) $_SESSION['student_id'] : null;
}

function current_admin_id(): ?int
{
    return isset($_SESSION['admin_id']) ? (int) $_SESSION['admin_id'] : null;
}

function require_student(): void
{
    if (current_student_id() === null) {
        set_flash('error', 'Please sign in as a student to continue.');
        redirect('student-login.php');
    }
}

function require_admin(): void
{
    if (current_admin_id() === null) {
        set_flash('error', 'Please sign in as an administrator to continue.');
        redirect('admin-login.php');
    }
}
