<?php

require_once __DIR__ . '/../includes/auth.php';

require_teacher();

$studentId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $studentId > 0;
$errors = [];
$student = [
    'name' => '',
    'roll_no' => '',
    'class_name' => '',
];

if ($isEdit) {
    $student = fetch_student_by_id($pdo, $studentId);

    if (!$student) {
        set_flash('error', 'Student not found.');
        redirect('teacher/students.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student['name'] = trim($_POST['name'] ?? '');
    $student['roll_no'] = strtoupper(trim($_POST['roll_no'] ?? ''));
    $student['class_name'] = trim($_POST['class_name'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($student['name'] === '') {
        $errors[] = 'Student name is required.';
    }

    if ($student['roll_no'] === '') {
        $errors[] = 'Roll number is required.';
    }

    if ($student['class_name'] === '') {
        $errors[] = 'Class is required.';
    }

    if (!$isEdit && $password === '') {
        $errors[] = 'Password is required for new students.';
    }

    if ($password !== '' && strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    $duplicateStatement = $pdo->prepare('SELECT COUNT(*) FROM students WHERE roll_no = ? AND id != ?');
    $duplicateStatement->execute([$student['roll_no'], $studentId]);

    if ((int) $duplicateStatement->fetchColumn() > 0) {
        $errors[] = 'This roll number is already assigned to another student.';
    }

    if (empty($errors)) {
        if ($isEdit) {
            if ($password !== '') {
                $statement = $pdo->prepare('UPDATE students SET name = ?, roll_no = ?, class_name = ?, password = ? WHERE id = ?');
                $statement->execute([
                    $student['name'],
                    $student['roll_no'],
                    $student['class_name'],
                    password_hash($password, PASSWORD_DEFAULT),
                    $studentId,
                ]);
            } else {
                $statement = $pdo->prepare('UPDATE students SET name = ?, roll_no = ?, class_name = ? WHERE id = ?');
                $statement->execute([
                    $student['name'],
                    $student['roll_no'],
                    $student['class_name'],
                    $studentId,
                ]);
            }

            set_flash('success', 'Student updated successfully.');
        } else {
            $statement = $pdo->prepare('INSERT INTO students (name, roll_no, class_name, password) VALUES (?, ?, ?, ?)');
            $statement->execute([
                $student['name'],
                $student['roll_no'],
                $student['class_name'],
                password_hash($password, PASSWORD_DEFAULT),
            ]);

            set_flash('success', 'Student added successfully.');
        }

        redirect('teacher/students.php');
    }
}

$pageTitle = $isEdit ? 'Edit Student' : 'Add Student';
$activePage = 'students';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-heading reveal">
    <div>
        <span class="eyebrow"><?php echo $isEdit ? 'Update student' : 'Create student'; ?></span>
        <h1><?php echo $isEdit ? 'Edit Student' : 'Add New Student'; ?></h1>
        <p><?php echo $isEdit ? 'Update profile details or reset the student password.' : 'Create a new student account for the portal.'; ?></p>
    </div>
    <div class="page-actions">
        <a class="button button-ghost" href="<?php echo e(url('teacher/students.php')); ?>">Back to Students</a>
    </div>
</section>

<section class="card reveal">
    <?php echo render_errors($errors); ?>

    <form method="post" class="form-grid validate-form" novalidate>
        <div class="field">
            <label for="name">Student Name</label>
            <input id="name" name="name" type="text" value="<?php echo e($student['name']); ?>" required data-label="Student name">
        </div>

        <div class="field">
            <label for="roll_no">Roll Number</label>
            <input id="roll_no" name="roll_no" type="text" value="<?php echo e($student['roll_no']); ?>" required data-label="Roll number">
        </div>

        <div class="field">
            <label for="class_name">Class</label>
            <input id="class_name" name="class_name" type="text" value="<?php echo e($student['class_name']); ?>" required data-label="Class">
        </div>

        <div class="field">
            <label for="password"><?php echo $isEdit ? 'New Password (optional)' : 'Password'; ?></label>
            <input id="password" name="password" type="password" <?php echo $isEdit ? '' : 'required'; ?> data-label="Password" data-min-length="6">
        </div>

        <div class="field-full inline-actions">
            <button type="submit" class="button button-primary"><?php echo $isEdit ? 'Save Changes' : 'Create Student'; ?></button>
            <a class="button button-ghost" href="<?php echo e(url('teacher/students.php')); ?>">Cancel</a>
        </div>
    </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
