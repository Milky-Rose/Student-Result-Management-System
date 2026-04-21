<?php

require_once __DIR__ . '/../includes/auth.php';

if (student_logged_in()) {
    redirect('student/dashboard.php');
}

if (teacher_logged_in()) {
    redirect('teacher/dashboard.php');
}

$rollNo = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rollNo = strtoupper(trim($_POST['roll_no'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($rollNo === '') {
        $errors[] = 'Roll number is required.';
    }

    if ($password === '') {
        $errors[] = 'Password is required.';
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('SELECT id, name, roll_no, class_name, password FROM students WHERE roll_no = ? LIMIT 1');
        $statement->execute([$rollNo]);
        $student = $statement->fetch();

        if (!$student || !password_verify($password, $student['password'])) {
            $errors[] = 'Invalid roll number or password.';
        } else {
            login_student($student);
            set_flash('success', 'Welcome back, ' . $student['name'] . '.');
            redirect('student/dashboard.php');
        }
    }
}

$pageTitle = 'Student Login';
$activePage = 'student-login';

include __DIR__ . '/../includes/header.php';
?>

<section class="login-layout reveal">
    <article class="login-card">
        <h1>Sign in to view your academic results.</h1>

        <?php echo render_errors($errors); ?>

        <form method="post" class="validate-form" novalidate>
            <div class="field">
                <label for="roll_no">Roll Number</label>
                <input id="roll_no" name="roll_no" type="text" value="<?php echo e($rollNo); ?>" required data-label="Roll number">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required data-label="Password" data-min-length="6">
            </div>

            <button type="submit" class="button button-primary">Login as Student</button>
        </form>
    </article>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
