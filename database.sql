-- Student Projects Database Setup
-- Run this SQL script in phpMyAdmin to create your database and table

-- Step 1: Create the database
CREATE DATABASE IF NOT EXISTS student_projects;

-- Step 2: Use the database
USE projects_db;

-- Step 3: Create the projects table
CREATE TABLE IF NOT EXISTS projects (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    project_name VARCHAR(150) NOT NULL,
    start_date DATE NOT NULL,
    description TEXT NOT NULL,
    programming_languages VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Step 4: Insert sample data (optional - for testing)
INSERT INTO projects (student_name, project_name, start_date, description, programming_languages) 
VALUES 
('John Doe', 'School Management System', '2024-12-01', 'A comprehensive system to manage student records, attendance, and grades.', 'HTML, CSS, PHP, MySQL'),
('Jane Smith', 'E-Library Platform', '2024-11-15', 'An online library where students can browse and download educational books.', 'HTML, Bootstrap, PHP, MySQL'),
('Peter Johnson', 'Weather App', '2024-12-10', 'Real-time weather information for cities around Rwanda.', 'HTML, CSS, JavaScript, PHP');

-- Verify the data was inserted
SELECT * FROM projects;
