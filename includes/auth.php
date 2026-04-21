<?php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';

function student_logged_in()
{
    return !empty($_SESSION['student_id']);
}

function teacher_logged_in()
{
    return !empty($_SESSION['teacher_id']);
}

function login_student($student)
{
    session_regenerate_id(true);

    unset(
        $_SESSION['teacher_id'],
        $_SESSION['teacher_username'],
        $_SESSION['teacher_name']
    );

    $_SESSION['role'] = 'student';
    $_SESSION['student_id'] = $student['id'];
    $_SESSION['student_name'] = $student['name'];
    $_SESSION['student_roll'] = $student['roll_no'];
}

function login_teacher($teacher)
{
    session_regenerate_id(true);

    unset(
        $_SESSION['student_id'],
        $_SESSION['student_name'],
        $_SESSION['student_roll']
    );

    $_SESSION['role'] = 'teacher';
    $_SESSION['teacher_id'] = $teacher['id'];
    $_SESSION['teacher_username'] = $teacher['username'];
    $_SESSION['teacher_name'] = $teacher['full_name'] ?: $teacher['username'];
}

function require_student()
{
    if (!student_logged_in()) {
        set_flash('error', 'Please log in as a student to continue.');
        redirect('student/login.php');
    }
}

function require_teacher()
{
    if (!teacher_logged_in()) {
        set_flash('error', 'Please log in as a teacher/admin to continue.');
        redirect('teacher/login.php');
    }
}

function logout_user()
{
    unset(
        $_SESSION['role'],
        $_SESSION['student_id'],
        $_SESSION['student_name'],
        $_SESSION['student_roll'],
        $_SESSION['teacher_id'],
        $_SESSION['teacher_username'],
        $_SESSION['teacher_name']
    );

    session_regenerate_id(true);
}
