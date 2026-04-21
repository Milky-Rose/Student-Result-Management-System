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

$highestMark = null;
$lowestMark = null;

foreach ($resultRows as $row) {
    if ($row['marks'] === null || $row['marks'] === '') {
        continue;
    }

    $mark = (float) $row['marks'];
    $highestMark = $highestMark === null ? $mark : max($highestMark, $mark);
    $lowestMark = $lowestMark === null ? $mark : min($lowestMark, $mark);
}

$pageTitle = 'Student Dashboard';
$activePage = 'dashboard';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-heading reveal">
    <div>
        <span class="eyebrow">Student dashboard</span>
        <h1>Welcome, <?php echo e($student['name']); ?></h1>
        <p>Here is your current academic overview and result progress.</p>
    </div>
    <div class="page-actions">
        <a class="button button-ghost" href="<?php echo e(url('student/profile.php')); ?>">View Profile</a>
        <a class="button button-primary" href="<?php echo e(url('student/results.php')); ?>">Open Full Results</a>
    </div>
</section>

<section class="summary-panel reveal">
    <div class="summary-items">
        <article class="summary-item">
            <h3>Subjects Entered</h3>
            <div class="stat-number"><?php echo e($summary['entered_subjects']); ?>/<?php echo e($summary['total_subjects']); ?></div>
        </article>
        <article class="summary-item">
            <h3>Total Marks</h3>
            <div class="stat-number"><?php echo e((int) $summary['total_marks']); ?></div>
        </article>
        <article class="summary-item">
            <h3>Percentage</h3>
            <div class="stat-number"><?php echo e(format_percentage($summary['percentage'])); ?>%</div>
        </article>
        <article class="summary-item">
            <h3>Grade</h3>
            <div class="stat-number"><?php echo e($summary['grade']); ?></div>
        </article>
    </div>
</section>

<section class="dashboard-grid reveal">
    <article class="card profile-card">
        <div class="section-heading">
            <div>
                <h2>Profile Snapshot</h2>
                <p>Your personal information stored by the school.</p>
            </div>
        </div>

        <div class="profile-grid">
            <div class="profile-item">
                <span>Name</span>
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
                <span>Registered On</span>
                <strong><?php echo e(date('d M Y', strtotime($student['created_at']))); ?></strong>
            </div>
        </div>
    </article>

    <article class="card">
        <div class="section-heading">
            <div>
                <h2>Performance Highlights</h2>
                <p>Quick insight from your available results.</p>
            </div>
        </div>

        <ul class="feature-list">
            <li>Completion status: <?php echo e(format_percentage($summary['completion_rate'])); ?>% of subjects updated.</li>
            <li>Highest mark: <?php echo $highestMark !== null ? e((int) $highestMark) : 'Not available yet'; ?></li>
            <li>Lowest mark: <?php echo $lowestMark !== null ? e((int) $lowestMark) : 'Not available yet'; ?></li>
            <li>Overall grade: <?php echo e($summary['grade']); ?></li>
        </ul>
    </article>
</section>

<section class="table-card reveal">
    <div class="section-heading">
        <div>
            <h2>Subject Result Preview</h2>
            <p>Your current subject-wise marks.</p>
        </div>
    </div>

    <?php if (empty($resultRows)): ?>
        <div class="empty-state">
            <h3>No subjects found</h3>
            <p class="muted">Your teachers have not added any subjects yet.</p>
        </div>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultRows as $row): ?>
                        <tr>
                            <td><?php echo e($row['subject_name']); ?></td>
                            <td><?php echo $row['marks'] !== null ? e((int) $row['marks']) : 'Pending'; ?></td>
                            <td>
                                <?php if ($row['marks'] !== null): ?>
                                    <span class="status-badge status-good">Published</span>
                                <?php else: ?>
                                    <span class="status-badge status-pending">Awaiting marks</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
