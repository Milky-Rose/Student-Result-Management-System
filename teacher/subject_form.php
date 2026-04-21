<?php

require_once __DIR__ . '/../includes/auth.php';

require_teacher();

$subjectId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $subjectId > 0;
$errors = [];
$subject = [
    'subject_name' => '',
];

if ($isEdit) {
    $statement = $pdo->prepare('SELECT id, subject_name FROM subjects WHERE id = ?');
    $statement->execute([$subjectId]);
    $subject = $statement->fetch();

    if (!$subject) {
        set_flash('error', 'Subject not found.');
        redirect('teacher/subjects.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject['subject_name'] = trim($_POST['subject_name'] ?? '');

    if ($subject['subject_name'] === '') {
        $errors[] = 'Subject name is required.';
    }

    $duplicateStatement = $pdo->prepare('SELECT COUNT(*) FROM subjects WHERE subject_name = ? AND id != ?');
    $duplicateStatement->execute([$subject['subject_name'], $subjectId]);

    if ((int) $duplicateStatement->fetchColumn() > 0) {
        $errors[] = 'A subject with this name already exists.';
    }

    if (empty($errors)) {
        if ($isEdit) {
            $statement = $pdo->prepare('UPDATE subjects SET subject_name = ? WHERE id = ?');
            $statement->execute([$subject['subject_name'], $subjectId]);
            set_flash('success', 'Subject updated successfully.');
        } else {
            $statement = $pdo->prepare('INSERT INTO subjects (subject_name) VALUES (?)');
            $statement->execute([$subject['subject_name']]);
            set_flash('success', 'Subject added successfully.');
        }

        redirect('teacher/subjects.php');
    }
}

$pageTitle = $isEdit ? 'Edit Subject' : 'Add Subject';
$activePage = 'subjects';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-heading reveal">
    <div>
        <span class="eyebrow"><?php echo $isEdit ? 'Update subject' : 'Create subject'; ?></span>
        <h1><?php echo $isEdit ? 'Edit Subject' : 'Add New Subject'; ?></h1>
        <p><?php echo $isEdit ? 'Update an existing subject name.' : 'Create a subject that teachers can use for mark entry.'; ?></p>
    </div>
    <div class="page-actions">
        <a class="button button-ghost" href="<?php echo e(url('teacher/subjects.php')); ?>">Back to Subjects</a>
    </div>
</section>

<section class="card reveal">
    <?php echo render_errors($errors); ?>

    <form method="post" class="validate-form" novalidate>
        <div class="field">
            <label for="subject_name">Subject Name</label>
            <input id="subject_name" name="subject_name" type="text" value="<?php echo e($subject['subject_name']); ?>" required data-label="Subject name">
        </div>

        <div class="inline-actions">
            <button type="submit" class="button button-primary"><?php echo $isEdit ? 'Save Changes' : 'Create Subject'; ?></button>
            <a class="button button-ghost" href="<?php echo e(url('teacher/subjects.php')); ?>">Cancel</a>
        </div>
    </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
