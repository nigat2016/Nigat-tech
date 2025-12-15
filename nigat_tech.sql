-- Create database
CREATE DATABASE IF NOT EXISTS nigat_tech_db;
USE nigat_tech_db;

-- Admin users table
CREATE TABLE admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin with your password "root123"
INSERT INTO admin_users (username, password, email, full_name) 
VALUES ('admin', '$2y$10$r6Xkq5Y2L8T9V7B1N4M3QO7P6A8C9E0D2F1G3H5J7K9L2N4M6P8Q0R2S4U6', 'admin@nigattech.com', 'System Administrator');

-- Blog posts table
CREATE TABLE blog_posts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    excerpt TEXT,
    image_path VARCHAR(255),
    author VARCHAR(100),
    category VARCHAR(50),
    views INT DEFAULT 0,
    status ENUM('published', 'draft') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Service orders table
CREATE TABLE service_orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    service_type ENUM('passport', 'video_editing', 'web_development', 'logo_design') NOT NULL,
    passport_type ENUM('regular', '5_day', '2_day') DEFAULT 'regular',
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT,
    additional_notes TEXT,
    order_date DATE,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Promotions table
CREATE TABLE promotions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    company_name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    logo_path VARCHAR(255),
    website_url VARCHAR(255),
    contact_email VARCHAR(100),
    contact_phone VARCHAR(20),
    start_date DATE,
    end_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact messages table
CREATE TABLE contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

-- Add to service_orders table
ALTER TABLE service_orders 
ADD COLUMN national_id_path VARCHAR(255) AFTER additional_notes,
ADD COLUMN birth_certificate_path VARCHAR(255) AFTER national_id_path,
ADD COLUMN other_documents TEXT AFTER birth_certificate_path;

-- Create documents table for better organization
CREATE TABLE IF NOT EXISTS order_documents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    document_type ENUM('national_id', 'birth_certificate', 'other') NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_size INT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES service_orders(id) ON DELETE CASCADE


-- Portfolio table
CREATE TABLE IF NOT EXISTS portfolio_projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category ENUM('web', 'passport', 'video', 'design', 'other') DEFAULT 'web',
    image_path VARCHAR(255),
    tags TEXT,
    live_url VARCHAR(255),
    code_url VARCHAR(255),
    client_name VARCHAR(100),
    completion_date DATE,
    featured BOOLEAN DEFAULT FALSE,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sample data
INSERT INTO portfolio_projects (title, description, category, tags, client_name, featured) VALUES
('E-commerce Website', 'Complete online store with payment integration', 'web', 'PHP,MySQL,JavaScript', 'Fashion Store', TRUE),
('Passport Processing System', 'Automated passport application system', 'passport', 'Document Upload,Security', 'Government Agency', TRUE),
('Corporate Video Series', 'Complete video production and editing', 'video', 'Adobe Premiere,Motion Graphics', 'Tech Corp', TRUE);
);
