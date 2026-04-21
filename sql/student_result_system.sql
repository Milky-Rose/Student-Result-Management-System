CREATE DATABASE IF NOT EXISTS student_result_system;
USE student_result_system;

DROP TABLE IF EXISTS results;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS teachers;

CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(150) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    roll_no VARCHAR(50) NOT NULL UNIQUE,
    class_name VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(120) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    marks DECIMAL(5,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_results_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_results_subject FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT unique_student_subject UNIQUE (student_id, subject_id)
);

INSERT INTO teachers (id, username, full_name, password) VALUES
(1, 'admin', 'System Administrator', '$2y$10$TrvFLpQXOUu1o0owubpHt..Wge4EBZx2uOMrgA97bZckySc/rPDOW');

INSERT INTO students (id, name, roll_no, class_name, password) VALUES
(1, 'Aarav Sharma', 'STU001', '10-A', '$2y$10$4nauzSZAHSs8GW3pHegj6.oO5nvR5dlodv95nrvoN6Xrao5tYSALK'),
(2, 'Meera Singh', 'STU002', '10-A', '$2y$10$4nauzSZAHSs8GW3pHegj6.oO5nvR5dlodv95nrvoN6Xrao5tYSALK'),
(3, 'Rohan Patel', 'STU003', '10-B', '$2y$10$4nauzSZAHSs8GW3pHegj6.oO5nvR5dlodv95nrvoN6Xrao5tYSALK');

INSERT INTO subjects (id, subject_name) VALUES
(1, 'Computer Studies'),
(2, 'English'),
(3, 'Mathematics'),
(4, 'Science'),
(5, 'Social Science');

INSERT INTO results (student_id, subject_id, marks) VALUES
(1, 1, 95),
(1, 2, 88),
(1, 3, 92),
(1, 4, 90),
(1, 5, 86),
(2, 1, 84),
(2, 2, 79),
(2, 3, 81),
(2, 4, 77),
(2, 5, 83),
(3, 1, 73),
(3, 2, 69),
(3, 3, 75);
