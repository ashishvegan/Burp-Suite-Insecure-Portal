-- SQL to create the database and sample data for the Insecure Student Portal
CREATE DATABASE IF NOT EXISTS student_portal;
USE student_portal;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255)
);

INSERT INTO users (username, password) VALUES ('admin', 'admin'), ('student', 'password');
INSERT INTO students (name, email) VALUES ('Alice Johnson', 'alice@example.com'), ('Bob Kumar', 'bob@example.com');
