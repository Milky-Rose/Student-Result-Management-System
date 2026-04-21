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

$pageTitle = 'My Results';
$activePage = 'results';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-heading reveal">
    <div>
        <span class="eyebrow">Result sheet</span>
        <h1><?php echo e($student['name']); ?> - Results</h1>
        <p>Subject-wise marks, total score, percentage, and grade.</p>
    </div>
</section>

<section class="summary-panel reveal">
    <div class="summary-items">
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
        <article class="summary-item">
            <h3>Published Subjects</h3>
            <div class="stat-number"><?php echo e($summary['entered_subjects']); ?>/<?php echo e($summary['total_subjects']); ?></div>
        </article>
    </div>
</section>

<section class="table-card reveal">
    <div class="section-heading">
        <div>
            <h2>Detailed Marksheet</h2>
            <p>Marks are shown only when teachers publish them.</p>
        </div>
    </div>

    <?php if (empty($resultRows)): ?>
        <div class="empty-state">
            <h3>No results available</h3>
            <p class="muted">Please check back after your teachers add subjects and marks.</p>
        </div>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultRows as $row): ?>
                        <tr>
                            <td><?php echo e($row['subject_name']); ?></td>
                            <td><?php echo $row['marks'] !== null ? e((int) $row['marks']) . ' / 100' : 'Pending'; ?></td>
                            <td>
                                <?php if ($row['marks'] === null): ?>
                                    <span class="status-badge status-pending">Not published</span>
                                <?php elseif ($row['marks'] >= 40): ?>
                                    <span class="status-badge status-good">Pass</span>
                                <?php else: ?>
                                    <span class="status-badge status-bad">Needs improvement</span>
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
