<?php

require_once __DIR__ . '/../includes/auth.php';

require_teacher();

$totalStudents = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$totalSubjects = (int) $pdo->query('SELECT COUNT(*) FROM subjects')->fetchColumn();
$totalResults = (int) $pdo->query('SELECT COUNT(*) FROM results')->fetchColumn();
$averageMarks = (float) $pdo->query('SELECT COALESCE(AVG(marks), 0) FROM results')->fetchColumn();

$topPerformers = $pdo->query(
    'SELECT students.id, students.name, students.roll_no, students.class_name,
            ROUND(AVG(results.marks), 2) AS percentage,
            COUNT(results.id) AS entered_subjects
     FROM students
     LEFT JOIN results ON results.student_id = students.id
     GROUP BY students.id
     HAVING entered_subjects > 0
     ORDER BY percentage DESC, students.name ASC
     LIMIT 5'
)->fetchAll();

$recentStudents = $pdo->query(
    'SELECT id, name, roll_no, class_name, created_at
     FROM students
     ORDER BY created_at DESC, id DESC
     LIMIT 5'
)->fetchAll();

$pageTitle = 'Teacher Dashboard';
$activePage = 'dashboard';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-heading reveal">
    <div>
        <span class="eyebrow">Teacher dashboard</span>
        <h1>Academic overview</h1>
        <p>Manage student data, subject setup, and mark publication from one place.</p>
    </div>
    <div class="page-actions">
        <a class="button button-primary" href="<?php echo e(url('teacher/student_form.php')); ?>">Add Student</a>
        <a class="button button-secondary" href="<?php echo e(url('teacher/subject_form.php')); ?>">Add Subject</a>
    </div>
</section>

<section class="stats-grid reveal">
    <article class="stats-card">
        <strong>Total Students</strong>
        <div class="stat-number"><?php echo e($totalStudents); ?></div>
    </article>
    <article class="stats-card">
        <strong>Total Subjects</strong>
        <div class="stat-number"><?php echo e($totalSubjects); ?></div>
    </article>
    <article class="stats-card">
        <strong>Published Marks</strong>
        <div class="stat-number"><?php echo e($totalResults); ?></div>
    </article>
    <article class="stats-card">
        <strong>Average Mark</strong>
        <div class="stat-number"><?php echo e(format_percentage($averageMarks)); ?></div>
    </article>
</section>

<section class="dashboard-grid reveal">
    <article class="table-card">
        <div class="section-heading">
            <div>
                <h2>Top Performers</h2>
                <p>Students ranked by average marks across published subjects.</p>
            </div>
            <div class="section-actions">
                <a class="button button-ghost button-sm" href="<?php echo e(url('teacher/results.php')); ?>">View All Results</a>
            </div>
        </div>

        <?php if (empty($topPerformers)): ?>
            <div class="empty-state">
                <h3>No results yet</h3>
                <p class="muted">Add subjects and marks to populate this leaderboard.</p>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Roll No</th>
                            <th>Class</th>
                            <th>Average</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topPerformers as $student): ?>
                            <tr>
                                <td><?php echo e($student['name']); ?></td>
                                <td><?php echo e($student['roll_no']); ?></td>
                                <td><?php echo e($student['class_name']); ?></td>
                                <td><?php echo e(format_percentage($student['percentage'])); ?>%</td>
                                <td><?php echo e(calculate_grade($student['percentage'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>

    <article class="card">
        <div class="section-heading">
            <div>
                <h2>Recent Students</h2>
                <p>Latest records added to the system.</p>
            </div>
        </div>

        <?php if (empty($recentStudents)): ?>
            <div class="empty-state">
                <h3>No students added</h3>
                <p class="muted">Use the add student form to start building the roster.</p>
            </div>
        <?php else: ?>
            <ul class="stack-list">
                <?php foreach ($recentStudents as $student): ?>
                    <li>
                        <strong><?php echo e($student['name']); ?></strong>
                        <span class="muted"> - <?php echo e($student['roll_no']); ?>, <?php echo e($student['class_name']); ?>, added on <?php echo e(date('d M Y', strtotime($student['created_at']))); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
