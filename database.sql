-- Safe Nest Family Database Schema
-- Phase 1: Foundation

CREATE DATABASE IF NOT EXISTS safe_nest_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE safe_nest_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('super_admin', 'admin', 'counselor', 'viewer') DEFAULT 'viewer',
    is_active TINYINT(1) DEFAULT 1,
    failed_login_attempts INT DEFAULT 0,
    last_login DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- Audit logs table
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(100) NOT NULL,
    details TEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- Pages table
CREATE TABLE pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    meta_description VARCHAR(255) NULL,
    is_published TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug)
) ENGINE=InnoDB;

-- Programs table
CREATE TABLE programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug)
) ENGINE=InnoDB;

-- Blog posts table
CREATE TABLE blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    excerpt VARCHAR(500) NULL,
    image VARCHAR(255) NULL,
    author_id INT NOT NULL,
    is_published TINYINT(1) DEFAULT 0,
    published_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_slug (slug),
    INDEX idx_published (is_published, published_at)
) ENGINE=InnoDB;

-- Cases table
CREATE TABLE cases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    case_number VARCHAR(50) UNIQUE NOT NULL,
    client_name VARCHAR(100) NOT NULL,
    client_phone VARCHAR(20) NULL,
    client_email VARCHAR(100) NULL,
    case_type ENUM('counseling', 'child_protection', 'family_support', 'other') NOT NULL,
    status ENUM('open', 'in_progress', 'closed', 'follow_up') DEFAULT 'open',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    assigned_to INT NULL,
    notes_encrypted TEXT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_case_number (case_number),
    INDEX idx_status (status),
    INDEX idx_assigned_to (assigned_to)
) ENGINE=InnoDB;

-- Donations table
CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_name VARCHAR(100) NOT NULL,
    donor_email VARCHAR(100) NULL,
    donor_phone VARCHAR(20) NULL,
    amount DECIMAL(10, 2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'RWF',
    donation_type ENUM('one_time', 'monthly', 'annual') DEFAULT 'one_time',
    payment_method VARCHAR(50) NULL,
    reference_number VARCHAR(100) NULL,
    notes TEXT NULL,
    donated_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_donated_at (donated_at),
    INDEX idx_donor_email (donor_email)
) ENGINE=InnoDB;

-- Impact metrics table
CREATE TABLE impact_metrics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    metric_name VARCHAR(100) NOT NULL,
    metric_value INT NOT NULL,
    metric_type ENUM('families_helped', 'children_protected', 'counseling_sessions', 'programs_run', 'other') NOT NULL,
    description TEXT NULL,
    recorded_at DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_metric_type (metric_type),
    INDEX idx_recorded_at (recorded_at)
) ENGINE=InnoDB;

-- Contact submissions table
CREATE TABLE contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    ip_address VARCHAR(45) NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- Insert default admin user (password: Admin@123)
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@safenest.rw', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'super_admin');

-- Insert sample pages
INSERT INTO pages (title, slug, content) VALUES
('Home', 'home', '<h1>Welcome to Safe Nest Family</h1><p>Building stronger families in Rwanda.</p>'),
('About Us', 'about', '<h1>About Safe Nest Family</h1><p>We are dedicated to family counseling and child protection.</p>');

-- Insert sample programs
INSERT INTO programs (title, slug, description, is_active) VALUES
('Family Counseling', 'family-counseling', 'Professional counseling services for families facing challenges. Our trained counselors provide support and guidance.', 1),
('Child Protection', 'child-protection', 'Ensuring the safety and well-being of children through advocacy, education, and direct intervention services.', 1),
('Community Support', 'community-support', 'Building resilient communities through education, resources, and sustainable family support programs.', 1);

-- Insert sample blog posts
INSERT INTO blog_posts (title, slug, content, excerpt, author_id, is_published, published_at) VALUES
('Welcome to Safe Nest Family', 'welcome-to-safe-nest-family', 'We are excited to launch our new website and share our mission with you. Safe Nest Family is committed to building stronger families across Rwanda.', 'Introducing our mission and vision for stronger families.', 1, 1, NOW()),
('The Importance of Family Counseling', 'importance-of-family-counseling', 'Family counseling plays a crucial role in maintaining healthy relationships and resolving conflicts. Learn more about how we can help.', 'Discover the benefits of professional family counseling.', 1, 1, NOW());

-- Insert sample impact metrics
INSERT INTO impact_metrics (metric_name, metric_value, metric_type, description, recorded_at) VALUES
('Families Helped in 2024', 150, 'families_helped', 'Total families assisted through our programs', '2024-01-01'),
('Children Protected', 320, 'children_protected', 'Children provided with protection services', '2024-01-01'),
('Counseling Sessions', 450, 'counseling_sessions', 'Total counseling sessions conducted', '2024-01-01'),
('Programs Run', 12, 'programs_run', 'Community programs organized', '2024-01-01');

-- Insert sample donations
INSERT INTO donations (donor_name, donor_email, amount, currency, donation_type, donated_at) VALUES
('John Doe', 'john@example.com', 50000, 'RWF', 'one_time', '2024-01-15'),
('Jane Smith', 'jane@example.com', 100000, 'RWF', 'monthly', '2024-01-20'),
('Anonymous', NULL, 75000, 'RWF', 'one_time', '2024-02-01');
