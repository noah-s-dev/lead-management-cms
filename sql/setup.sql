-- Lead Management CMS - Database Setup
-- Run this file to set up the complete database with sample data

-- Create database
CREATE DATABASE IF NOT EXISTS lead_management_cms;
USE lead_management_cms;

-- Users table for authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Leads table for lead management
CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    company VARCHAR(100),
    position VARCHAR(100),
    source VARCHAR(50),
    status ENUM('New', 'Contacted', 'Qualified', 'Closed') DEFAULT 'New',
    notes TEXT,
    follow_up_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_follow_up_date (follow_up_date),
    INDEX idx_company (company),
    INDEX idx_email (email)
);

-- Insert sample admin user (username: admin, password: admin123)
INSERT IGNORE INTO users (username, email, password_hash, first_name, last_name) VALUES 
('admin', 'admin@example.com', '$2y$10$rkTcmK.gZJhKOFAYm1h0zeLYzbMB0JsCQxcSJEo2Z0Fqxk2WlhBAi', 'Admin', 'User');

-- Get the admin user ID for sample leads
SET @admin_id = (SELECT id FROM users WHERE username = 'admin');

-- Insert sample leads
INSERT IGNORE INTO leads (user_id, first_name, last_name, email, phone, company, position, source, status, notes, follow_up_date) VALUES
(@admin_id, 'John', 'Smith', 'john.smith@techcorp.com', '+1-555-0101', 'TechCorp Inc', 'CTO', 'Website', 'New', 'Interested in our enterprise solution', '2025-01-15'),
(@admin_id, 'Sarah', 'Johnson', 'sarah.j@innovate.com', '+1-555-0102', 'Innovate Solutions', 'Marketing Director', 'Referral', 'Contacted', 'Had initial call, very promising', '2025-01-12'),
(@admin_id, 'Mike', 'Davis', 'mike.davis@startup.io', '+1-555-0103', 'StartupIO', 'Founder', 'Social Media', 'Qualified', 'Ready to move forward with proposal', '2025-01-10'),
(@admin_id, 'Lisa', 'Wilson', 'lisa.wilson@bigcorp.com', '+1-555-0104', 'BigCorp Ltd', 'VP Sales', 'Trade Show', 'Closed', 'Deal completed successfully', NULL),
(@admin_id, 'David', 'Brown', 'david.b@smallbiz.com', '+1-555-0105', 'Small Business Co', 'Owner', 'Cold Call', 'New', 'Initial contact made, needs follow-up', '2025-01-20'),
(@admin_id, 'Emma', 'Taylor', 'emma.taylor@growth.com', '+1-555-0106', 'Growth Partners', 'CEO', 'LinkedIn', 'Contacted', 'Scheduled demo for next week', '2025-01-18'),
(@admin_id, 'Robert', 'Miller', 'robert.m@enterprise.com', '+1-555-0107', 'Enterprise Corp', 'IT Director', 'Email Campaign', 'New', 'Downloaded whitepaper, needs follow-up', '2025-01-22'),
(@admin_id, 'Jennifer', 'Garcia', 'jen.garcia@startup2.io', '+1-555-0108', 'Startup2 Inc', 'Co-founder', 'Conference', 'Qualified', 'Budget approved, ready to proceed', '2025-01-14');

-- Display setup completion message
SELECT 'Database setup completed successfully!' as message;
SELECT 'Default login - Username: admin, Password: admin123' as login_info;

