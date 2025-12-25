-- Portfolio Database Setup Script
-- Run this script to create all necessary tables

-- Create database (uncomment if needed)
-- CREATE DATABASE portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE portfolio_db;

-- Admin table
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- About section
CREATE TABLE IF NOT EXISTS about (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title TEXT NOT NULL,
    content TEXT NOT NULL,
    image_path VARCHAR(255),
    cv_path VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Contact info
CREATE TABLE IF NOT EXISTS contact_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    dob DATE,
    gender VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Experience
CREATE TABLE IF NOT EXISTS experience (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    description TEXT,
    start_date DATE,
    end_date DATE,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Education
CREATE TABLE IF NOT EXISTS education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institution VARCHAR(100) NOT NULL,
    degree VARCHAR(100) NOT NULL,
    description TEXT,
    completion_year YEAR,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Skills
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    percentage INT NOT NULL CHECK (percentage >= 0 AND percentage <= 100),
    category ENUM('frontend', 'backend', 'other') NOT NULL,
    icon VARCHAR(50),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Projects
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    technologies VARCHAR(255),
    project_link VARCHAR(255),
    github_link VARCHAR(255),
    icon VARCHAR(50) DEFAULT 'fas fa-project-diagram',
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Certificates
CREATE TABLE IF NOT EXISTS certificate (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    issuer VARCHAR(100),
    completion_date DATE,
    certificate_link VARCHAR(255),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Social Links
CREATE TABLE IF NOT EXISTS social_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform VARCHAR(50) NOT NULL,
    url VARCHAR(255) NOT NULL,
    icon_class VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Interests
CREATE TABLE IF NOT EXISTS interests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contact_id INT,
    name VARCHAR(50) NOT NULL,
    icon VARCHAR(50),
    FOREIGN KEY (contact_id) REFERENCES contact_info(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
INSERT IGNORE INTO admin (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com');

-- Insert sample contact info
INSERT IGNORE INTO contact_info (id, phone, email, address, dob, gender) VALUES 
(1, '9137522282', 'malik@example.com', 'Your Address Here', '1995-01-01', 'Male');

-- Insert sample about info
INSERT IGNORE INTO about (title, content) VALUES 
('PHP Developer', 'I am a passionate Full Stack Developer with expertise in PHP, Laravel, and CodeIgniter frameworks. I have hands-on experience in building responsive websites and web applications using modern technologies.');

-- Insert sample skills
INSERT IGNORE INTO skills (name, percentage, category, icon) VALUES 
('PHP', 90, 'backend', 'fab fa-php'),
('Laravel', 85, 'backend', 'fas fa-code'),
('JavaScript', 80, 'frontend', 'fab fa-js-square'),
('HTML/CSS', 95, 'frontend', 'fab fa-html5'),
('MySQL', 85, 'backend', 'fas fa-database'),
('Git', 75, 'other', 'fab fa-git-alt');

-- Insert sample projects
INSERT IGNORE INTO projects (title, description, technologies, icon) VALUES 
('Portfolio Website', 'A responsive portfolio website built with PHP and modern web technologies.', 'PHP, MySQL, JavaScript, Tailwind CSS', 'fas fa-globe'),
('E-commerce Platform', 'Full-featured e-commerce solution with admin panel and payment integration.', 'Laravel, MySQL, Bootstrap, PayPal API', 'fas fa-shopping-cart'),
('Task Management System', 'A collaborative task management application for teams.', 'CodeIgniter, MySQL, jQuery, AJAX', 'fas fa-tasks');

-- Insert sample social links
INSERT IGNORE INTO social_links (platform, url, icon_class) VALUES 
('GitHub', 'https://github.com/yourusername', 'fab fa-github'),
('LinkedIn', 'https://linkedin.com/in/yourusername', 'fab fa-linkedin'),
('Twitter', 'https://twitter.com/yourusername', 'fab fa-twitter');

-- Insert sample interests
INSERT IGNORE INTO interests (contact_id, name, icon) VALUES 
(1, 'Web Development', 'fas fa-code'),
(1, 'Technology', 'fas fa-laptop'),
(1, 'Learning', 'fas fa-book');