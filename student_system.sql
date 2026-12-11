-- Page 5 & 6: Example Database (student_system) and Example Table (students)

CREATE DATABASE IF NOT EXISTS student_system;
USE student_system;

CREATE TABLE IF NOT EXISTS courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS subjects (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    subject_code VARCHAR(20) NOT NULL UNIQUE,
    subject_name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    course VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    enrollment_date DATE DEFAULT (CURRENT_DATE),
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE
);

-- Sample data from Page 6 (Example Table: students)
INSERT IGNORE INTO courses (course_code, course_name) VALUES
    ('BSCS', 'Bachelor of Science in Computer Science'),
    ('BSIT', 'Bachelor of Science in Information Technology'),
    ('BSCE', 'Bachelor of Science in Computer Engineering');

INSERT IGNORE INTO students (student_id, student_number, full_name, course) VALUES
    (1, '2026-001', 'Juan Dela Cruz', 'BSCS'),
    (2, '2026-002', 'Maria Santos', 'BSIT'),
    (3, '2026-003', 'Pedro Reyes', 'BSCE');
