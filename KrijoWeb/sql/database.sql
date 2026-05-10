-- Krijo databazën
CREATE DATABASE IF NOT EXISTS krijoweb_db;
USE krijoweb_db;

-- Tabela për porositë e klientëve
CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    package VARCHAR(50) NOT NULL,
    project_type VARCHAR(50) NOT NULL,
    message TEXT NOT NULL,
    deadline DATE,
    status ENUM('pending', 'in_review', 'approved', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela për mesazhet e kontaktit
CREATE TABLE IF NOT EXISTS contacts (
    contact_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela për përdoruesit admin
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela për projektet (portfolio)
CREATE TABLE IF NOT EXISTS projects (
    project_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    project_url VARCHAR(255),
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela për statistikat e vizitave
CREATE TABLE IF NOT EXISTS site_stats (
    stat_id INT AUTO_INCREMENT PRIMARY KEY,
    visit_date DATE UNIQUE NOT NULL,
    page_views INT DEFAULT 0,
    unique_visitors INT DEFAULT 0
);

-- Insert admin user (username: admin, password: admin123)
-- PASSWORD: admin123 = hash me MD5 (për demo, në praktikë përdorni password_hash())
INSERT INTO users (username, password, email, role) VALUES 
('admin', MD5('admin123'), 'admin@krijoweb.tech', 'admin');

-- Insert sample projects for portfolio
INSERT INTO projects (title, description, image_url, category) VALUES 
('E-Commerce Platform', 'Dyqan online me integrim pagesash dhe admin panel', 'https://via.placeholder.com/400x300/4a90e2/ffffff?text=E-Commerce', 'ecommerce'),
('Corporate Website', 'Faqe profesionale për kompani me CMS custom', 'https://via.placeholder.com/400x300/50c878/ffffff?text=Corporate', 'corporate'),
('Portfolio Personal', 'Website modern për freelancer me blog', 'https://via.placeholder.com/400x300/f39c12/ffffff?text=Portfolio', 'portfolio');

-- Krijo indekse për performancë më të mirë
CREATE INDEX idx_orders_email ON orders(email);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_contacts_email ON contacts(email);
CREATE INDEX idx_orders_created_at ON orders(created_at);

-- Shfaq të gjitha tabelat
SHOW TABLES;