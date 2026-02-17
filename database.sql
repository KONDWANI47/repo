-- Create database
CREATE DATABASE IF NOT EXISTS repo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE repo_db;

-- Create website_requests table
CREATE TABLE IF NOT EXISTS website_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    company VARCHAR(255),
    industry VARCHAR(255) NOT NULL,
    contact_method VARCHAR(50) NOT NULL,
    
    project_name VARCHAR(255) NOT NULL,
    website_type VARCHAR(100) NOT NULL,
    current_website VARCHAR(255),
    description TEXT NOT NULL,
    target_audience TEXT NOT NULL,
    business_goals TEXT NOT NULL,
    competitors TEXT,
    
    features TEXT,
    features_description TEXT,
    pages VARCHAR(100) NOT NULL,

    budget VARCHAR(100) NOT NULL,
    timeline VARCHAR(100) NOT NULL,
    
    has_design VARCHAR(50) NOT NULL,
    domain_status VARCHAR(50) NOT NULL,
    hosting_status VARCHAR(50) NOT NULL,
    content_status VARCHAR(50) NOT NULL,
    languages VARCHAR(255) NOT NULL,
    integrations TEXT,
    
    maintenance_needed VARCHAR(50) NOT NULL,
    seo_needed VARCHAR(50) NOT NULL,
    traffic_expectation VARCHAR(50),
    
    inspiration TEXT,
    additional TEXT,
    referral VARCHAR(100),
    

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'pending',
    
    INDEX idx_email (email),
    INDEX idx_created_at (created_at),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create admin_users table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (username: admin, password: admin123)
INSERT IGNORE INTO admin_users (username, password_hash, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com');
