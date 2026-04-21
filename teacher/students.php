<?php

require_once __DIR__ . '/../includes/auth.php';

require_teacher();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_student_id'])) {
    $studentId = (int) $_POST['delete_student_id'];
    $deleteStatement = $pdo->prepare('DELETE FROM students WHERE id = ?');
    $deleteStatement->execute([$studentId]);
    set_flash('success', 'Student deleted successfully.');
    redirect('teacher/students.php');
}

$search = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;
$whereSql = '';
$params = [];

if ($search !== '') {
    $whereSql = 'WHERE students.name LIKE :search OR students.roll_no LIKE :search OR students.class_name LIKE :search';
    $params[':search'] = '%' . $search . '%';
}

$countStatement = $pdo->prepare('SELECT COUNT(*) FROM students ' . $whereSql);
foreach ($params as $key => $value) {
    $countStatement->bindValue($key, $value);
}
$countStatement->execute();
$totalStudents = (int) $countStatement->fetchColumn();
$totalPages = max(1, (int) ceil($totalStudents / $perPage));

if ($page > $totalPages && $totalStudents > 0) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$statement = $pdo->prepare(
    'SELECT students.id, students.name, students.roll_no, students.class_name, students.created_at,
            COUNT(results.id) AS entered_subjects,
            COALESCE(ROUND(AVG(results.marks), 2), 0) AS average_marks
     FROM students
     LEFT JOIN results ON results.student_id = students.id
     ' . $whereSql . '
     GROUP BY students.id
     ORDER BY students.created_at DESC, students.id DESC
     LIMIT :limit OFFSET :offset'
);

foreach ($params as $key => $value) {
    $statement->bindValue($key, $value);
}

$statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
$statement->bindValue(':offset', $offset, PDO::PARAM_INT);
$statement->execute();
$students = $statement->fetchAll();

$pageTitle = 'Manage Students';
$activePage = 'students';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-heading reveal">
    <div>
        <span class="eyebrow">Student management</span>
        <h1>Students</h1>
        <p>Add new students, search the roster, and manage their result entries.</p>
    </div>
    <div class="page-actions">
        <a class="button button-primary" href="<?php echo e(url('teacher/student_form.php')); ?>">Add Student</a>
    </div>
</section>

<section class="card reveal">
    <form method="get" class="search-form">
        <div class="field">
            <label for="q">Search by name, class, or roll number</label>
            <input id="q" name="q" type="text" value="<?php echo e($search); ?>" placeholder="Search students">
        </div>
        <button type="submit" class="button button-secondary">Search</button>
        <a class="button button-ghost" href="<?php echo e(url('teacher/students.php')); ?>">Reset</a>
    </form>
</section>

<section class="table-card reveal">
    <div class="section-heading">
        <div>
            <h2>Student List</h2>
            <p><?php echo e($totalStudents); ?> student record(s) found.</p>
        </div>
    </div>

    <?php if (empty($students)): ?>
        <div class="empty-state">
            <h3>No students found</h3>
            <p class="muted">Try a different search or add the first student to begin.</p>
        </div>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Roll No</th>
                        <th>Class</th>
                        <th>Results Entered</th>
                        <th>Average</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td>
                                <strong><?php echo e($student['name']); ?></strong><br>
                                <span class="muted">Added <?php echo e(date('d M Y', strtotime($student['created_at']))); ?></span>
                            </td>
                            <td><?php echo e($student['roll_no']); ?></td>
                            <td><?php echo e($student['class_name']); ?></td>
                            <td><?php echo e($student['entered_subjects']); ?></td>
                            <td><?php echo $student['entered_subjects'] > 0 ? e(format_percentage($student['average_marks'])) . '%' : 'Not available'; ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="button button-ghost button-sm" href="<?php echo e(url('teacher/student_form.php?id=' . $student['id'])); ?>">Edit</a>
                                    <a class="button button-secondary button-sm" href="<?php echo e(url('teacher/marks.php?student_id=' . $student['id'])); ?>">Marks</a>
                                    <form method="post">
                                        <input type="hidden" name="delete_student_id" value="<?php echo e($student['id']); ?>">
                                        <button type="submit" class="button button-danger button-sm" data-confirm="Delete this student and all related marks?">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php echo render_pagination($page, $totalPages, 'teacher/students.php', ['q' => $search]); ?>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
