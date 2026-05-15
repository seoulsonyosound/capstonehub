-- UA-CIT CapstoneHub Database Schema

CREATE DATABASE IF NOT EXISTS capstone_repo;
USE capstone_repo;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Capstone Projects Table
CREATE TABLE IF NOT EXISTS capstone_projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    members TEXT NOT NULL,
    adviser VARCHAR(255) NOT NULL,
    school_year VARCHAR(50) NOT NULL,
    category ENUM('Education', 'Healthcare', 'Business', 'Government', 'Environment', 'Agriculture', 'Tourism', 'Technology', 'Finance', 'Transportation', 'Security', 'Entertainment', 'Others') NOT NULL,
    abstract TEXT NOT NULL,
    technologies TEXT NOT NULL,
    image VARCHAR(255),
    document VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
