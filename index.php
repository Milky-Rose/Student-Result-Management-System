<?php

require_once __DIR__ . '/includes/auth.php';

if (teacher_logged_in()) {
    redirect('teacher/dashboard.php');
}

if (student_logged_in()) {
    redirect('student/dashboard.php');
}

$pageTitle = 'Student Result Management System';
$activePage = 'home';
$bodyClass = 'landing-body';

include __DIR__ . '/includes/header.php';
?>

<section class="hero reveal">
    <div class="hero-copy">
        <h1>Track students, subjects, and results from one clean portal.</h1>

        <div class="hero-actions">
            <a class="button button-primary" href="<?php echo e(url('student/login.php')); ?>">Student Login</a>
            <a class="button button-secondary" href="<?php echo e(url('teacher/login.php')); ?>">Teacher/Admin Login</a>
        </div>

    </div>

</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
