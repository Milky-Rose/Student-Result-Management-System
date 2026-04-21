<?php

require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? 'Student Result Management System';
$activePage = $activePage ?? '';
$bodyClass = $bodyClass ?? '';
$isTeacher = teacher_logged_in();
$isStudent = student_logged_in();

$navItems = [];

if ($isTeacher) {
    $navItems = [
        'dashboard' => ['label' => 'Dashboard', 'path' => 'teacher/dashboard.php'],
        'students' => ['label' => 'Students', 'path' => 'teacher/students.php'],
        'subjects' => ['label' => 'Subjects', 'path' => 'teacher/subjects.php'],
        'results' => ['label' => 'Results', 'path' => 'teacher/results.php'],
    ];
} elseif ($isStudent) {
    $navItems = [
        'dashboard' => ['label' => 'Dashboard', 'path' => 'student/dashboard.php'],
        'profile' => ['label' => 'Profile', 'path' => 'student/profile.php'],
        'results' => ['label' => 'Results', 'path' => 'student/results.php'],
    ];
} else {
    $navItems = [
        'home' => ['label' => 'Home', 'path' => 'index.php'],
        'student-login' => ['label' => 'Student Login', 'path' => 'student/login.php'],
        'teacher-login' => ['label' => 'Teacher Login', 'path' => 'teacher/login.php'],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(url('css/style.css')); ?>">
</head>
<body class="<?php echo e($bodyClass); ?>">
    <div class="page-shell">
        <header class="site-header">
            <div class="brand-block">
                <a class="brand" href="<?php echo e(url('index.php')); ?>">
                    <span class="brand-mark">SR</span>
                    <span>
                        <strong>Student Result System</strong>
                        <small><?php echo $isTeacher ? 'Teacher/Admin Workspace' : ($isStudent ? 'Student Workspace' : 'Academic Portal'); ?></small>
                    </span>
                </a>
            </div>

            <nav class="site-nav">
                <?php foreach ($navItems as $key => $item): ?>
                    <a class="<?php echo $activePage === $key ? 'nav-link is-active' : 'nav-link'; ?>" href="<?php echo e(url($item['path'])); ?>">
                        <?php echo e($item['label']); ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="header-meta">
                <?php if ($isTeacher || $isStudent): ?>
                    <span class="role-pill <?php echo $isTeacher ? 'role-teacher' : 'role-student'; ?>">
                        <?php echo $isTeacher ? 'Teacher/Admin' : 'Student'; ?>
                    </span>
                    <span class="user-pill"><?php echo e(current_user_label()); ?></span>
                    <a class="button button-ghost button-sm" href="<?php echo e(url('logout.php')); ?>">Logout</a>
                <?php endif; ?>
            </div>
        </header>

        <main class="main-content">
            <?php echo display_flash(); ?>
