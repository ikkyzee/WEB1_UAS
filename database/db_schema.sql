-- Database Schema for Karunia Textile
-- Database Name: karunia_textile

CREATE DATABASE IF NOT EXISTS karunia_textile;
USE karunia_textile;

-- 1. Users Table (Authentication & Role Management)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Will store hashed passwords
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    profile_pic VARCHAR(255),
    role ENUM('admin', 'gudang', 'toko', 'purchasing', 'finance') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Suppliers (Purchasing)
CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    contact_person VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Products (Gudang & Toko)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50),
    unit VARCHAR(20) DEFAULT 'pcs', -- e.g., meters, rolls, kg
    stock_gudang DECIMAL(10, 2) DEFAULT 0.00, -- Inventory in Warehouse
    stock_toko DECIMAL(10, 2) DEFAULT 0.00,   -- Inventory in Store
    price_buy DECIMAL(15, 2) DEFAULT 0.00,
    price_sell DECIMAL(15, 2) DEFAULT 0.00,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 4. Check In / Check Out / Transfers (Inventory Logs)
CREATE TABLE IF NOT EXISTS inventory_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    type ENUM('in_purchase', 'out_sale', 'transfer_to_toko', 'adjustment_plus', 'adjustment_minus', 'return') NOT NULL,
    quantity DECIMAL(10, 2) NOT NULL,
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- 5. Purchases (Purchasing)
CREATE TABLE IF NOT EXISTS purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id INT NOT NULL,
    user_id INT NOT NULL, -- Who created the PO
    purchase_date DATE NOT NULL,
    total_amount DECIMAL(15, 2) DEFAULT 0.00,
    status ENUM('pending', 'approved', 'received', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS purchase_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    purchase_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity DECIMAL(10, 2) NOT NULL,
    price DECIMAL(10, 2) NOT NULL, -- Cost price at that moment
    subtotal DECIMAL(15, 2) NOT NULL,
    FOREIGN KEY (purchase_id) REFERENCES purchases(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- 6. Sales (Toko)
CREATE TABLE IF NOT EXISTS sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL, -- Cashier
    sale_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(15, 2) DEFAULT 0.00,
    payment_method ENUM('cash', 'transfer', 'credit') DEFAULT 'cash',
    status ENUM('completed', 'pending', 'cancelled') DEFAULT 'completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS sale_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity DECIMAL(10, 2) NOT NULL,
    price DECIMAL(10, 2) NOT NULL, -- Selling price at that moment
    subtotal DECIMAL(15, 2) NOT NULL,
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- ==========================================
-- SEED DATA
-- ==========================================

-- 1. Users
-- Password '123456' -> $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
INSERT INTO users (username, password, full_name, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@karunia.com', 'admin'),
('staff_gudang', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Budi Gudang', 'gudang@karunia.com', 'gudang'),
('staff_toko', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Siti Toko', 'toko@karunia.com', 'toko'),
('staff_purchasing', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Andi Purchasing', 'purchasing@karunia.com', 'purchasing'),
('staff_finance', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dewi Finance', 'finance@karunia.com', 'finance');

-- 2. Suppliers
INSERT INTO suppliers (name, contact_person, phone, email, address) VALUES
('CV. Kain Maju', 'Pak Ahmad', '081234567890', 'sales@kainmaju.com', 'Jl. Tekstil Raya No. 1, Bandung'),
('PT. Benang Sejahtera', 'Ibu Ratna', '081987654321', 'info@benangsejahtera.com', 'Kawasan Industri Pulogadung, Jakarta'),
('UD. Warna Abadi', 'Koh Aliong', '085678912345', 'warna.abadi@gmail.com', 'Pasar Tanah Abang Blok A, Jakarta');

-- 3. Products
INSERT INTO products (code, name, category, unit, stock_gudang, stock_toko, price_buy, price_sell, image_url) VALUES
('CTN-001', 'Cotton Combed 30s - Hitam', 'Cotton', 'kg', 100.00, 20.00, 85000.00, 110000.00, 'cotton_black.jpg'),
('CTN-002', 'Cotton Combed 30s - Putih', 'Cotton', 'kg', 150.00, 30.00, 80000.00, 105000.00, 'cotton_white.jpg'),
('RAY-001', 'Rayon Viscose - Motif Bunga', 'Rayon', 'roll', 50.00, 10.00, 500000.00, 750000.00, 'rayon_flower.jpg'),
('TGS-001', 'Toyobo Gold Silk', 'Toyobo', 'meter', 500.00, 100.00, 25000.00, 45000.00, 'toyobo_gold.jpg'),
('Dnm-001', 'Denim 14oz - Indigo', 'Denim', 'meter', 200.00, 50.00, 60000.00, 95000.00, 'denim_indigo.jpg');

-- 4. Purchases
INSERT INTO purchases (supplier_id, user_id, purchase_date, total_amount, status) VALUES
(1, 4, DATE_SUB(CURDATE(), INTERVAL 10 DAY), 8500000.00, 'received');

INSERT INTO purchase_items (purchase_id, product_id, quantity, price, subtotal) VALUES
(1, 1, 100, 85000.00, 8500000.00);

-- Purchase 2
INSERT INTO purchases (supplier_id, user_id, purchase_date, total_amount, status) VALUES
(2, 4, CURDATE(), 4000000.00, 'pending');

INSERT INTO purchase_items (purchase_id, product_id, quantity, price, subtotal) VALUES
(2, 2, 50, 80000.00, 4000000.00);

-- 5. Inventory Logs
INSERT INTO inventory_logs (product_id, user_id, type, quantity, note) VALUES
(1, 4, 'in_purchase', 100.00, 'Initial Purchase Receive'),
(1, 2, 'transfer_to_toko', 20.00, 'Display Stock Transfer');

INSERT INTO inventory_logs (product_id, user_id, type, quantity, note) VALUES
(2, 4, 'in_purchase', 180.00, 'Initial Stock'),
(2, 2, 'transfer_to_toko', 30.00, 'Initial Transfer');

-- 6. Sales
-- Sale 1
INSERT INTO sales (user_id, sale_date, total_amount, payment_method, status) VALUES
(3, DATE_SUB(NOW(), INTERVAL 2 DAY), 2200000.00, 'transfer', 'completed');

INSERT INTO sale_items (sale_id, product_id, quantity, price, subtotal) VALUES
(1, 1, 20, 110000.00, 2200000.00);

-- Sale 2
INSERT INTO sales (user_id, sale_date, total_amount, payment_method, status) VALUES
(3, NOW(), 450000.00, 'cash', 'completed');

INSERT INTO sale_items (sale_id, product_id, quantity, price, subtotal) VALUES
(2, 4, 10, 45000.00, 450000.00);
