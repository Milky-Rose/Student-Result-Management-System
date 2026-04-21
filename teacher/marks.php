<?php

require_once __DIR__ . '/../includes/auth.php';

require_teacher();

$studentId = isset($_GET['student_id']) ? (int) $_GET['student_id'] : 0;
$student = fetch_student_by_id($pdo, $studentId);

if (!$student) {
    set_flash('error', 'Student not found.');
    redirect('teacher/students.php');
}

$errors = [];
$subjects = fetch_student_result_rows($pdo, $studentId);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($subjects)) {
        $errors[] = 'Please add subjects before entering marks.';
    }

    if (empty($errors)) {
        $deleteStatement = $pdo->prepare('DELETE FROM results WHERE student_id = ? AND subject_id = ?');
        $upsertStatement = $pdo->prepare(
            'INSERT INTO results (student_id, subject_id, marks)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE marks = VALUES(marks)'
        );

        try {
            $pdo->beginTransaction();

            foreach ($subjects as $subject) {
                $fieldName = 'marks_' . $subject['subject_id'];
                $rawValue = trim($_POST[$fieldName] ?? '');

                if ($rawValue === '') {
                    $deleteStatement->execute([$studentId, $subject['subject_id']]);
                    continue;
                }

                if (!is_numeric($rawValue) || $rawValue < 0 || $rawValue > 100) {
                    $errors[] = 'Marks for ' . $subject['subject_name'] . ' must be between 0 and 100.';
                    continue;
                }

                $upsertStatement->execute([$studentId, $subject['subject_id'], $rawValue]);
            }

            if (!empty($errors)) {
                $pdo->rollBack();
            } else {
                $pdo->commit();
                set_flash('success', 'Marks updated successfully for ' . $student['name'] . '.');
                redirect('teacher/marks.php?student_id=' . $studentId);
            }
        } catch (Exception $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $errors[] = 'Unable to save marks right now. Please try again.';
        }
    }

    if (!empty($_POST)) {
        foreach ($subjects as &$subject) {
            $fieldName = 'marks_' . $subject['subject_id'];
            $subject['marks'] = $_POST[$fieldName] === '' ? null : $_POST[$fieldName];
        }
        unset($subject);
    }
}

$summary = summarize_results($subjects);

$pageTitle = 'Manage Marks';
$activePage = 'students';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-heading reveal">
    <div>
        <span class="eyebrow">Result entry</span>
        <h1>Manage Marks for <?php echo e($student['name']); ?></h1>
        <p>Roll no: <?php echo e($student['roll_no']); ?> | Class: <?php echo e($student['class_name']); ?></p>
    </div>
    <div class="page-actions">
        <a class="button button-ghost" href="<?php echo e(url('teacher/students.php')); ?>">Back to Students</a>
    </div>
</section>

<section class="summary-panel reveal">
    <div class="summary-items">
        <article class="summary-item">
            <h3>Entered Subjects</h3>
            <div class="stat-number"><?php echo e($summary['entered_subjects']); ?>/<?php echo e($summary['total_subjects']); ?></div>
        </article>
        <article class="summary-item">
            <h3>Total Marks</h3>
            <div class="stat-number"><?php echo e((int) $summary['total_marks']); ?></div>
        </article>
        <article class="summary-item">
            <h3>Average</h3>
            <div class="stat-number"><?php echo e(format_percentage($summary['percentage'])); ?>%</div>
        </article>
        <article class="summary-item">
            <h3>Grade</h3>
            <div class="stat-number"><?php echo e($summary['grade']); ?></div>
        </article>
    </div>
</section>

<section class="card reveal">
    <?php echo render_errors($errors); ?>

    <?php if (empty($subjects)): ?>
        <div class="empty-state">
            <h3>No subjects available</h3>
            <p class="muted">Create subjects first, then return here to enter marks.</p>
            <a class="button button-primary" href="<?php echo e(url('teacher/subject_form.php')); ?>">Add Subject</a>
        </div>
    <?php else: ?>
        <form method="post" class="form-grid validate-form" novalidate>
            <?php foreach ($subjects as $subject): ?>
                <div class="field">
                    <label for="marks_<?php echo e($subject['subject_id']); ?>"><?php echo e($subject['subject_name']); ?></label>
                    <input
                        id="marks_<?php echo e($subject['subject_id']); ?>"
                        name="marks_<?php echo e($subject['subject_id']); ?>"
                        type="number"
                        min="0"
                        max="100"
                        value="<?php echo $subject['marks'] !== null ? e($subject['marks']) : ''; ?>"
                        data-label="<?php echo e($subject['subject_name']); ?> marks"
                    >
                </div>
            <?php endforeach; ?>

            <div class="field-full inline-actions">
                <button type="submit" class="button button-primary">Save Marks</button>
                <span class="pill">Leave a field blank to remove that subject's marks.</span>
            </div>
        </form>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
