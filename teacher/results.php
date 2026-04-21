<?php

require_once __DIR__ . '/../includes/auth.php';

require_teacher();

$search = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;
$whereSql = '';
$params = [];

if ($search !== '') {
    $whereSql = 'WHERE students.roll_no LIKE :search OR students.name LIKE :search';
    $params[':search'] = '%' . $search . '%';
}

$totalSubjects = (int) $pdo->query('SELECT COUNT(*) FROM subjects')->fetchColumn();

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
    'SELECT students.id, students.name, students.roll_no, students.class_name,
            COUNT(results.id) AS entered_subjects,
            COALESCE(SUM(results.marks), 0) AS total_marks,
            COALESCE(ROUND(AVG(results.marks), 2), 0) AS percentage
     FROM students
     LEFT JOIN results ON results.student_id = students.id
     ' . $whereSql . '
     GROUP BY students.id
     ORDER BY students.roll_no ASC
     LIMIT :limit OFFSET :offset'
);

foreach ($params as $key => $value) {
    $statement->bindValue($key, $value);
}

$statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
$statement->bindValue(':offset', $offset, PDO::PARAM_INT);
$statement->execute();
$rows = $statement->fetchAll();

$pageTitle = 'All Results';
$activePage = 'results';

include __DIR__ . '/../includes/header.php';
?>

<section class="page-heading reveal">
    <div>
        <span class="eyebrow">Result overview</span>
        <h1>All Student Results</h1>
        <p>Search by roll number and review each student's performance summary.</p>
    </div>
</section>

<section class="card reveal">
    <form method="get" class="search-form">
        <div class="field">
            <label for="q">Search by roll number or name</label>
            <input id="q" name="q" type="text" value="<?php echo e($search); ?>" placeholder="Search results">
        </div>
        <button type="submit" class="button button-secondary">Search</button>
        <a class="button button-ghost" href="<?php echo e(url('teacher/results.php')); ?>">Reset</a>
    </form>
</section>

<section class="table-card reveal">
    <div class="section-heading">
        <div>
            <h2>Result Summary</h2>
            <p><?php echo e($totalStudents); ?> student record(s) found.</p>
        </div>
    </div>

    <?php if (empty($rows)): ?>
        <div class="empty-state">
            <h3>No matching results</h3>
            <p class="muted">Try a different search term or start entering marks.</p>
        </div>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Roll No</th>
                        <th>Class</th>
                        <th>Subjects</th>
                        <th>Total Marks</th>
                        <th>Percentage</th>
                        <th>Grade</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?php echo e($row['name']); ?></td>
                            <td><?php echo e($row['roll_no']); ?></td>
                            <td><?php echo e($row['class_name']); ?></td>
                            <td><?php echo e($row['entered_subjects']); ?>/<?php echo e($totalSubjects); ?></td>
                            <td><?php echo e((int) $row['total_marks']); ?></td>
                            <td><?php echo $row['entered_subjects'] > 0 ? e(format_percentage($row['percentage'])) . '%' : 'Not available'; ?></td>
                            <td><?php echo $row['entered_subjects'] > 0 ? e(calculate_grade($row['percentage'])) : 'N/A'; ?></td>
                            <td>
                                <a class="button button-secondary button-sm" href="<?php echo e(url('teacher/marks.php?student_id=' . $row['id'])); ?>">Manage Marks</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php echo render_pagination($page, $totalPages, 'teacher/results.php', ['q' => $search]); ?>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
