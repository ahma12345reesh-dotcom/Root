CREATE DATABASE root;
USE root;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100),
    role VARCHAR(20)
);

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20),
    title VARCHAR(100),
    description TEXT,
    credit_hours INT,
    capacity INT
);

CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    course_id INT,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE course_prerequisites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT,
    prerequisite_course_id INT
);

CREATE TABLE completed_courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    course_id INT,
    status VARCHAR(20)
);

INSERT INTO users(name,email,password,role) VALUES
('Admin','admin@test.com','123456','admin'),
('Ahmad','student@test.com','123456','student');

INSERT INTO courses(course_code,title,description,credit_hours,capacity) VALUES
('CS101','Programming 1','Basics of Programming',3,30),
('CS102','Data Structures','Data Structures Course',3,25),
('CS201','Database','Database Systems',3,20);

INSERT INTO course_prerequisites(course_id,prerequisite_course_id) VALUES
(2,1),
(3,2);

INSERT INTO completed_courses(student_id,course_id,status) VALUES
(2,1,'completed');
