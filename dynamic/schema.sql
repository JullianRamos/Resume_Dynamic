-- Run this in phpMyAdmin or MySQL client
CREATE DATABASE IF NOT EXISTS resume_db;
USE resume_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

INSERT INTO users (username, password_hash) VALUES
('admin', SHA2('admin123', 256))
ON DUPLICATE KEY UPDATE username = username;

CREATE TABLE IF NOT EXISTS about (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content TEXT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(100) NOT NULL,
    details TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    technologies VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    institution VARCHAR(150) NOT NULL,
    year VARCHAR(20) NOT NULL,
    details TEXT
);

-- Sample data
INSERT INTO about (content) VALUES
('Replace this text with your real about section.');

INSERT INTO skills (category, details) VALUES
('Languages', 'C, C++, Java, Python, JavaScript, PHP'),
('Frameworks', 'React, Laravel, Node.js, Express'),
('Tools', 'Git, VS Code, Figma, Postman'),
('Databases', 'MySQL, PostgreSQL, MongoDB'),
('Cloud & Infra', 'AWS, Google Cloud, Docker');

INSERT INTO projects (title, description, technologies) VALUES
('Student Portal System', 'A web app for students to view grades and announcements.', 'PHP, MySQL, Bootstrap'),
('Multimedia Portfolio', 'Showcases multimedia projects including graphics and videos.', 'HTML, CSS, JavaScript'),
('Task Manager Mobile App', 'To-do app with notifications.', 'React Native, Firebase');

INSERT INTO education (title, institution, year, details) VALUES
('BS in Computer Science', 'Your University', '202X', 'Replace with your course details.'),
('SHS - STEM Strand', 'Your SHS Name', 'YYYY', 'Replace with your research or thesis details.');
