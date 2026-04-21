<?php

require_once __DIR__ . '/../includes/auth.php';

require_student();

$student = fetch_student_by_id($pdo, $_SESSION['student_id']);

if (!$student) {
    logout_user();
    set_flash('error', 'Your account could not be found. Please log in again.');
    redirect('student/login.php');
}

$resultRows = fetch_student_result_rows($pdo, $student['id']);
$summary = summarize_results($resultRows);

$pageTitle = 'Student Profile';
$activePage = 'profile';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-heading reveal">
    <div>
        <span class="eyebrow">Student profile</span>
        <h1><?php echo e($student['name']); ?></h1>
        <p>Your personal information and academic summary.</p>
    </div>
    <div class="page-actions">
        <a class="button button-primary" href="<?php echo e(url('student/results.php')); ?>">View Results</a>
    </div>
</section>

<section class="panel-grid reveal">
    <article class="card profile-card">
        <h2>Basic Information</h2>
        <div class="profile-grid">
            <div class="profile-item">
                <span>Student Name</span>
                <strong><?php echo e($student['name']); ?></strong>
            </div>
            <div class="profile-item">
                <span>Roll Number</span>
                <strong><?php echo e($student['roll_no']); ?></strong>
            </div>
            <div class="profile-item">
                <span>Class</span>
                <strong><?php echo e($student['class_name']); ?></strong>
            </div>
            <div class="profile-item">
                <span>Account Created</span>
                <strong><?php echo e(date('d M Y', strtotime($student['created_at']))); ?></strong>
            </div>
        </div>
    </article>

    <article class="card">
        <h2>Academic Snapshot</h2>
        <ul class="feature-list">
            <li>Results published for <?php echo e($summary['entered_subjects']); ?> subject(s)</li>
            <li>Total marks: <?php echo e((int) $summary['total_marks']); ?></li>
            <li>Average percentage: <?php echo e(format_percentage($summary['percentage'])); ?>%</li>
            <li>Current grade: <?php echo e($summary['grade']); ?></li>
        </ul>
    </article>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
