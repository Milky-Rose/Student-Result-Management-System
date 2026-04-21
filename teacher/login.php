<?php

require_once __DIR__ . '/../includes/auth.php';

if (teacher_logged_in()) {
    redirect('teacher/dashboard.php');
}

if (student_logged_in()) {
    redirect('student/dashboard.php');
}

$username = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') {
        $errors[] = 'Username is required.';
    }

    if ($password === '') {
        $errors[] = 'Password is required.';
    }

    if (empty($errors)) {
        $statement = $pdo->prepare('SELECT id, username, full_name, password FROM teachers WHERE username = ? LIMIT 1');
        $statement->execute([$username]);
        $teacher = $statement->fetch();

        if (!$teacher || !password_verify($password, $teacher['password'])) {
            $errors[] = 'Invalid username or password.';
        } else {
            login_teacher($teacher);
            set_flash('success', 'Welcome back, ' . ($teacher['full_name'] ?: $teacher['username']) . '.');
            redirect('teacher/dashboard.php');
        }
    }
}

$pageTitle = 'Teacher/Admin Login';
$activePage = 'teacher-login';

include __DIR__ . '/../includes/header.php';
?>

<section class="login-layout reveal">
    <article class="login-card">
        <h1>Manage students, subjects, and result records securely.</h1>

        <?php echo render_errors($errors); ?>

        <form method="post" class="validate-form" novalidate>
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="<?php echo e($username); ?>" required data-label="Username">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required data-label="Password" data-min-length="6">
            </div>

            <button type="submit" class="button button-primary">Login as Teacher/Admin</button>
        </form>
    </article>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
