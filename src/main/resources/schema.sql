CREATE TABLE IF NOT EXISTS admin (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS teachers (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    teacher_id VARCHAR(32) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    dept VARCHAR(150) NOT NULL,
    mobile_number VARCHAR(32),
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS student (
    student_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    roll_number INT NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    father_name VARCHAR(150),
    mother_name VARCHAR(150),
    password VARCHAR(255) NOT NULL,
    mobile_number VARCHAR(32),
    email_id VARCHAR(254),
    address VARCHAR(1000),
    date_of_birth DATE
);

CREATE TABLE IF NOT EXISTS attendance (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    teacher_id VARCHAR(32) NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    status VARCHAR(20) NOT NULL,
    photo VARCHAR(500),
    CONSTRAINT uq_teacher_attendance_day UNIQUE (teacher_id, date)
);

CREATE TABLE IF NOT EXISTS student_attendance (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    student_id BIGINT NOT NULL,
    attendance_date DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Absent',
    remarks VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_student_attendance_day UNIQUE (student_id, attendance_date)
);

CREATE TABLE IF NOT EXISTS teacher_attendance_time (
    id INT PRIMARY KEY,
    cutoff_time TIME NOT NULL
);

INSERT INTO teacher_attendance_time (id, cutoff_time)
SELECT 1, '17:00:00'
WHERE NOT EXISTS (SELECT 1 FROM teacher_attendance_time WHERE id = 1);
