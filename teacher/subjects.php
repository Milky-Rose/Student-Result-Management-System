<?php

require_once __DIR__ . '/../includes/auth.php';

require_teacher();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_subject_id'])) {
    $subjectId = (int) $_POST['delete_subject_id'];
    $deleteStatement = $pdo->prepare('DELETE FROM subjects WHERE id = ?');
    $deleteStatement->execute([$subjectId]);
    set_flash('success', 'Subject deleted successfully.');
    redirect('teacher/subjects.php');
}

$subjects = $pdo->query(
    'SELECT subjects.id, subjects.subject_name, COUNT(results.id) AS result_entries
     FROM subjects
     LEFT JOIN results ON results.subject_id = subjects.id
     GROUP BY subjects.id
     ORDER BY subjects.subject_name ASC'
)->fetchAll();

$pageTitle = 'Manage Subjects';
$activePage = 'subjects';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-heading reveal">
    <div>
        <span class="eyebrow">Subject management</span>
        <h1>Subjects</h1>
        <p>Create and maintain the subjects used for result entry.</p>
    </div>
    <div class="page-actions">
        <a class="button button-primary" href="<?php echo e(url('teacher/subject_form.php')); ?>">Add Subject</a>
    </div>
</section>

<section class="table-card reveal">
    <div class="section-heading">
        <div>
            <h2>Subject List</h2>
            <p><?php echo e(count($subjects)); ?> subject(s) currently available.</p>
        </div>
    </div>

    <?php if (empty($subjects)): ?>
        <div class="empty-state">
            <h3>No subjects found</h3>
            <p class="muted">Add your first subject to start entering marks.</p>
        </div>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Subject Name</th>
                        <th>Mark Entries</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subjects as $subject): ?>
                        <tr>
                            <td><?php echo e($subject['subject_name']); ?></td>
                            <td><?php echo e($subject['result_entries']); ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="button button-ghost button-sm" href="<?php echo e(url('teacher/subject_form.php?id=' . $subject['id'])); ?>">Edit</a>
                                    <form method="post">
                                        <input type="hidden" name="delete_subject_id" value="<?php echo e($subject['id']); ?>">
                                        <button type="submit" class="button button-danger button-sm" data-confirm="Delete this subject and all attached marks?">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
