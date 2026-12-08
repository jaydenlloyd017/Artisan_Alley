-- Reference schema for Artisan Alley (database: artisan_alley).
-- Your database probably already has these tables. If so, skip this file.

CREATE DATABASE IF NOT EXISTS artisan_alley;
USE artisan_alley;

CREATE TABLE IF NOT EXISTS suppliers (
    supplier_id   INT AUTO_INCREMENT PRIMARY KEY,
    business_name VARCHAR(150) NOT NULL,
    description   TEXT,
    logo          VARCHAR(255),
    username      VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
    product_id    INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id   INT NOT NULL,
    product_code  VARCHAR(50)  NOT NULL,
    product_name  VARCHAR(150) NOT NULL,
    description   TEXT,
    price         DECIMAL(8,2) NOT NULL DEFAULT 0,
    stock         INT NOT NULL DEFAULT 0,
    image         VARCHAR(255),
    FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id)
);
