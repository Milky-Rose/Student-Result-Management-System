<?php

function url($path = '')
{
    $path = ltrim($path, '/');

    if ($path === '') {
        return BASE_URL !== '' ? BASE_URL : '/';
    }

    return (BASE_URL !== '' ? BASE_URL : '') . '/' . $path;
}

function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function set_flash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function display_flash()
{
    if (empty($_SESSION['flash'])) {
        return '';
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return sprintf(
        '<div class="alert alert-%s auto-dismiss">%s</div>',
        e($flash['type']),
        e($flash['message'])
    );
}

function render_errors($errors)
{
    if (empty($errors)) {
        return '';
    }

    $items = '';

    foreach ($errors as $error) {
        $items .= '<li>' . e($error) . '</li>';
    }

    return '<div class="alert alert-error"><ul class="error-list">' . $items . '</ul></div>';
}

function old($key, $default = '')
{
    return e($_POST[$key] ?? $default);
}

function calculate_grade($percentage)
{
    if ($percentage >= 90) {
        return 'A+';
    }

    if ($percentage >= 80) {
        return 'A';
    }

    if ($percentage >= 70) {
        return 'B';
    }

    if ($percentage >= 60) {
        return 'C';
    }

    if ($percentage >= 50) {
        return 'D';
    }

    if ($percentage >= 40) {
        return 'E';
    }

    return 'F';
}

function format_percentage($value)
{
    return number_format((float) $value, 2);
}

function summarize_results($rows)
{
    $enteredSubjects = 0;
    $totalMarks = 0;

    foreach ($rows as $row) {
        if ($row['marks'] !== null && $row['marks'] !== '') {
            $enteredSubjects++;
            $totalMarks += (float) $row['marks'];
        }
    }

    $totalSubjects = count($rows);
    $percentage = $enteredSubjects > 0 ? $totalMarks / $enteredSubjects : 0;

    return [
        'entered_subjects' => $enteredSubjects,
        'total_subjects' => $totalSubjects,
        'total_marks' => $totalMarks,
        'percentage' => round($percentage, 2),
        'grade' => $enteredSubjects > 0 ? calculate_grade($percentage) : 'N/A',
        'completion_rate' => $totalSubjects > 0 ? round(($enteredSubjects / $totalSubjects) * 100, 2) : 0,
    ];
}

function current_user_label()
{
    if (function_exists('teacher_logged_in') && teacher_logged_in()) {
        return $_SESSION['teacher_name'] ?? $_SESSION['teacher_username'] ?? 'Teacher';
    }

    if (function_exists('student_logged_in') && student_logged_in()) {
        return $_SESSION['student_name'] ?? 'Student';
    }

    return 'Guest';
}

function fetch_all_subjects($pdo)
{
    $statement = $pdo->query('SELECT id, subject_name FROM subjects ORDER BY subject_name ASC');
    return $statement->fetchAll();
}

function fetch_student_by_id($pdo, $studentId)
{
    $statement = $pdo->prepare('SELECT id, name, roll_no, class_name, created_at FROM students WHERE id = ?');
    $statement->execute([$studentId]);
    $student = $statement->fetch();

    return $student ?: null;
}

function fetch_student_result_rows($pdo, $studentId)
{
    $statement = $pdo->prepare(
        'SELECT subjects.id AS subject_id, subjects.subject_name, results.marks
         FROM subjects
         LEFT JOIN results
            ON results.subject_id = subjects.id
           AND results.student_id = ?
         ORDER BY subjects.subject_name ASC'
    );
    $statement->execute([$studentId]);

    return $statement->fetchAll();
}

function render_pagination($currentPage, $totalPages, $path, $params = [])
{
    if ($totalPages <= 1) {
        return '';
    }

    $links = '';

    for ($page = 1; $page <= $totalPages; $page++) {
        $queryString = http_build_query(array_merge($params, ['page' => $page]));
        $className = $page === $currentPage ? 'pagination-link is-active' : 'pagination-link';
        $links .= '<a class="' . e($className) . '" href="' . e(url($path) . '?' . $queryString) . '">' . $page . '</a>';
    }

    return '<div class="pagination">' . $links . '</div>';
}
