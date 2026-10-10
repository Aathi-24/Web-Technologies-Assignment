CREATE DATABASE IF NOT EXISTS student_portal;
USE student_portal;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    department VARCHAR(100),
    email VARCHAR(100),
    image_path VARCHAR(255),
    document_path VARCHAR(255)
);

INSERT IGNORE INTO users (username, password)
VALUES ('admin', 'admin123');

INSERT INTO students (name, department, email, image_path, document_path)
SELECT 'Arun Kumar', 'Computer Science', 'arun@gmail.com',
       'photo.png', 'certificate.pdf'
WHERE NOT EXISTS (SELECT 1 FROM students WHERE email = 'arun@gmail.com');

INSERT INTO students (name, department, email, image_path, document_path)
SELECT 'Priya Sharma', 'Information Technology', 'priya@gmail.com',
       'photo.png', 'certificate.pdf'
WHERE NOT EXISTS (SELECT 1 FROM students WHERE email = 'priya@gmail.com');
