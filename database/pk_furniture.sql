CREATE DATABASE IF NOT EXISTS pk_furniture;
USE pk_furniture;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Default Admin (Password: admin123)
-- Hash generated using password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (username, password, email) 
SELECT 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@pkfurniture.com'
WHERE NOT EXISTS (SELECT * FROM users WHERE username = 'admin');

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10,2) DEFAULT 0.00,
    image VARCHAR(255),
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Services Table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT,
    icon VARCHAR(50) DEFAULT 'fa-cogs',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inquiries/Messages Table
CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Blog Posts Table
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content TEXT NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Initial Data: Categories
INSERT INTO categories (name, slug, description) VALUES 
('Bedroom Furniture', 'bedroom-furniture', 'Comfortable and stylish bedroom sets'),
('Dining Collection', 'dining-collection', 'Elegant dining tables and chairs'),
('Living Room Furniture', 'living-room-furniture', 'Sofas, coffee tables and TV units'),
('Office Furniture', 'office-furniture', 'Professional desks and chairs'),
('Custom Wood Products', 'custom-wood-products', 'Tailor-made wooden solutions');

-- Initial Data: Services
INSERT INTO services (title, slug, description, icon) VALUES 
('Furniture Manufacturing', 'furniture-manufacturing', 'High quality furniture categorization and production.', 'fa-couch'),
('Custom Wood Working', 'custom-wood-working', 'Bespoke woodwork to fit your content.', 'fa-tools'),
('Bulk Supply', 'bulk-supply', 'Wholesale furniture for hotels and offices.', 'fa-truck-loading'),
('Repair & Maintenance', 'repair-maintenance', 'Restoring your old furniture to new.', 'fa-wrench');
