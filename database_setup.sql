-- ============================================
-- STOCK FLOW IMS - DATABASE SETUP
-- ============================================
-- Create Database
CREATE DATABASE IF NOT EXISTS db_sf_ims;
USE db_sf_ims;

-- ============================================
-- 1. USERS TABLE (Login & User Management)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    user_code VARCHAR(8) AS (CONCAT('USR-', LPAD(user_id, 4, '0'))) VIRTUAL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    phone VARCHAR(15),
    role ENUM('Admin', 'Manager', 'Staff') NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- 2. PRODUCTS TABLE (Add Product)
-- ============================================
CREATE TABLE IF NOT EXISTS products (
    product_id INT PRIMARY KEY AUTO_INCREMENT,
    product_code VARCHAR(9) AS (CONCAT('PRO-', LPAD(product_id, 4, '0'))) VIRTUAL,
    product_name VARCHAR(150) NOT NULL,
    brand VARCHAR(100),
    category VARCHAR(50) NOT NULL,
    unit_type VARCHAR(20) NOT NULL,
    purchase_price DECIMAL(10, 2) NOT NULL,
    sale_price DECIMAL(10, 2) NOT NULL,
    supplier_name VARCHAR(100) NOT NULL,
    stock_quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- 3. CUSTOMERS TABLE (Add Customer)
-- ============================================
CREATE TABLE IF NOT EXISTS customers (
    customer_id INT PRIMARY KEY AUTO_INCREMENT,
    customer_code VARCHAR(9) AS (CONCAT('CUS-', LPAD(customer_id, 4, '0'))) VIRTUAL,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(50) NOT NULL,
    state VARCHAR(50) NOT NULL,
    total_purchases INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- 4. SUPPLIERS TABLE (Add Supplier)
-- ============================================
CREATE TABLE IF NOT EXISTS suppliers (
    supplier_id INT PRIMARY KEY AUTO_INCREMENT,
    supplier_code VARCHAR(9) AS (CONCAT('SUP-', LPAD(supplier_id, 4, '0'))) VIRTUAL,
    supplier_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    contact_person VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(50) NOT NULL,
    state VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- 5. PURCHASES TABLE (Add Purchase)
-- ============================================
CREATE TABLE IF NOT EXISTS purchases (
    purchase_id INT PRIMARY KEY AUTO_INCREMENT,
    purchase_code VARCHAR(10) AS (CONCAT('PUR-', LPAD(purchase_id, 4, '0'))) VIRTUAL,
    supplier_id INT NOT NULL,
    purchase_date DATE NOT NULL,
    payment_status ENUM('Completed', 'Pending', 'Cancelled') NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    total_amount DECIMAL(10, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- ============================================
-- 6. SALES TABLE (Add Sale)
-- ============================================
CREATE TABLE IF NOT EXISTS sales (
    sale_id INT PRIMARY KEY AUTO_INCREMENT,
    sale_code VARCHAR(9) AS (CONCAT('SAL-', LPAD(sale_id, 4, '0'))) VIRTUAL,
    customer_id INT NOT NULL,
    sale_date DATE NOT NULL,
    payment_status ENUM('Paid', 'Unpaid', 'Refunded') NOT NULL,
    order_status ENUM('Completed', 'Pending', 'Cancelled') NOT NULL DEFAULT 'Completed',
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    total_amount DECIMAL(10, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- ============================================
-- 7. STOCK TABLE (Inventory Tracking)
-- ============================================
CREATE TABLE IF NOT EXISTS stock (
    stock_id INT PRIMARY KEY AUTO_INCREMENT,
    stock_code VARCHAR(10) AS (CONCAT('STK-', LPAD(stock_id, 4, '0'))) VIRTUAL,
    product_id INT NOT NULL UNIQUE,
    quantity_in_stock INT DEFAULT 0,
    reorder_level INT DEFAULT 10,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- ============================================
-- SAMPLE DATA (Optional - for testing)
-- ============================================

-- Insert sample users
INSERT INTO users (full_name, email, username, phone, role, password) VALUES
('Admin User', 'admin@stockflow.com', 'admin', '9876543210', 'Admin', MD5('admin123')),
('Manager User', 'manager@stockflow.com', 'manager', '9876543211', 'Manager', MD5('manager123')),
('Staff User', 'staff@stockflow.com', 'staff', '9876543212', 'Staff', MD5('staff123'));

-- Insert sample suppliers
INSERT INTO suppliers (supplier_name, email, phone, contact_person, address, city, state) VALUES
('Tech Supplies Ltd', 'tech@techsupplies.com', '9111111111', 'Rajesh Verma', 'MG Road', 'Mumbai', 'Maharashtra'),
('Global Traders', 'info@globaltraders.com', '9222222222', 'Neha Sharma', 'Nehru Place', 'Delhi', 'Delhi'),
('Premium Goods Co', 'sales@premiumgoods.com', '9333333333', 'Suresh Reddy', 'MG Road', 'Bangalore', 'Karnataka');

-- Insert sample products
INSERT INTO products (product_name, brand, category, unit_type, purchase_price, sale_price, supplier_name, stock_quantity) VALUES
('Laptop Pro', 'TechBrand', 'Electronics', 'pcs', 50000, 65000, 'Tech Supplies Ltd', 15),
('Office Chair', 'ComfortSeating', 'Furniture', 'pcs', 8000, 12000, 'Global Traders', 25),
('Cotton Shirt', 'StyleWear', 'Clothing', 'pcs', 350, 699, 'Premium Goods Co', 100);

-- Insert sample customers
INSERT INTO customers (customer_name, email, phone, address, city, state, total_purchases) VALUES
('Ravi Kumar', 'ravi.k@gmail.com', '9876543210', 'Navrangpura', 'Ahmedabad', 'Gujarat', 5),
('Priya Sharma', 'priya.s@yahoo.com', '9123456780', 'Bandra West', 'Mumbai', 'Maharashtra', 3),
('Amit Patel', 'amit.p@outlook.com', '9988776655', 'Whitefield', 'Bangalore', 'Karnataka', 8);
