-- QuickMarket 180 Schema (MySQL 8)
CREATE DATABASE IF NOT EXISTS quickmarket180
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE quickmarket180;

-- ROLES
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS tracking_events;
DROP TABLE IF EXISTS delivery_assignments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS carts;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS vendors;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS addresses;
DROP TABLE IF EXISTS vendor_payouts;
DROP TABLE IF EXISTS delivery_applications;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
  id TINYINT PRIMARY KEY,
  name ENUM('admin','vendor','customer','delivery') UNIQUE
);
INSERT IGNORE INTO roles (id, name) VALUES (1,'admin'),(2,'vendor'),(3,'customer'),(4,'delivery');

CREATE TABLE users (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(20) UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role_id TINYINT NOT NULL,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE addresses (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL,
  label VARCHAR(80),
  line1 VARCHAR(160), line2 VARCHAR(160), city VARCHAR(100),
  state VARCHAR(100), pincode VARCHAR(20), lat DECIMAL(9,6), lng DECIMAL(9,6),
  is_default TINYINT(1) DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE categories (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name ENUM('Food','Grocery','Kitchen Essentials','Home Decor','Pet Care') UNIQUE,
  slug VARCHAR(64) UNIQUE
);
INSERT IGNORE INTO categories (name,slug) VALUES
('Food','food'), ('Grocery','grocery'), ('Kitchen Essentials','kitchen-essentials'),
('Home Decor','home-decor'), ('Pet Care','pet-care');

CREATE TABLE vendors (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  owner_id BIGINT NOT NULL,
  name VARCHAR(160) NOT NULL,
  category_id INT NOT NULL,
  logo VARCHAR(255), banner VARCHAR(255),
  phone VARCHAR(20), email VARCHAR(160),
  gstin VARCHAR(32), fssai VARCHAR(32),
  address VARCHAR(255), lat DECIMAL(9,6), lng DECIMAL(9,6),
  open_time TIME, close_time TIME,
  is_open TINYINT(1) DEFAULT 1,
  commission_pct DECIMAL(5,2) DEFAULT 20.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (owner_id) REFERENCES users(id),
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE items (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  vendor_id BIGINT NOT NULL,
  name VARCHAR(160) NOT NULL,
  description TEXT,
  price_paise INT NOT NULL,
  mrp_paise INT,
  stock INT DEFAULT 0,
  max_qty_per_order INT DEFAULT 10,
  is_active TINYINT(1) DEFAULT 1,
  veg ENUM('veg','nonveg','na') DEFAULT 'na',
  image VARCHAR(255),
  FOREIGN KEY (vendor_id) REFERENCES vendors(id)
);

CREATE TABLE carts (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT NOT NULL UNIQUE,
  vendor_id BIGINT,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (vendor_id) REFERENCES vendors(id)
);

CREATE TABLE cart_items (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  cart_id BIGINT NOT NULL,
  item_id BIGINT NOT NULL,
  qty INT NOT NULL,
  UNIQUE KEY uq_cart_item (cart_id,item_id),
  FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
  FOREIGN KEY (item_id) REFERENCES items(id)
);

CREATE TABLE orders (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  order_code VARCHAR(18) UNIQUE,
  user_id BIGINT NOT NULL,
  vendor_id BIGINT NOT NULL,
  address_id BIGINT NOT NULL,
  status ENUM('PLACED','ACCEPTED','PREPARING','DISPATCHED','NEARBY','DELIVERED','CANCELLED') DEFAULT 'PLACED',
  subtotal_paise INT NOT NULL,
  delivery_fee_paise INT DEFAULT 0,
  discount_paise INT DEFAULT 0,
  tax_paise INT DEFAULT 0,
  grand_total_paise INT NOT NULL,
  payment_mode ENUM('COD','ONLINE') DEFAULT 'COD',
  payment_status ENUM('PENDING','PAID','FAILED','REFUNDED') DEFAULT 'PENDING',
  instructions VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (vendor_id) REFERENCES vendors(id),
  FOREIGN KEY (address_id) REFERENCES addresses(id)
);

CREATE TABLE order_items (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  order_id BIGINT NOT NULL,
  item_id BIGINT NOT NULL,
  name_snapshot VARCHAR(160) NOT NULL,
  price_paise INT NOT NULL,
  qty INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (item_id) REFERENCES items(id)
);

CREATE TABLE delivery_assignments (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  order_id BIGINT NOT NULL UNIQUE,
  partner_id BIGINT,
  status ENUM('UNASSIGNED','ASSIGNED','PICKED','EN_ROUTE','NEARBY','DELIVERED','FAILED') DEFAULT 'UNASSIGNED',
  assigned_at TIMESTAMP NULL,
  picked_at TIMESTAMP NULL,
  delivered_at TIMESTAMP NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (partner_id) REFERENCES users(id)
);

CREATE TABLE tracking_events (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  order_id BIGINT NOT NULL,
  label VARCHAR(64) NOT NULL,
  details VARCHAR(255),
  lat DECIMAL(9,6), lng DECIMAL(9,6),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id)
);

CREATE TABLE reviews (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  order_id BIGINT NOT NULL,
  user_id BIGINT NOT NULL,
  vendor_id BIGINT NOT NULL,
  rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  comment TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (vendor_id) REFERENCES vendors(id)
);

CREATE TABLE delivery_applications (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(160),
  city VARCHAR(100),
  vehicle_type ENUM('bike','scooter','cycle','other') DEFAULT 'bike',
  aadhar VARCHAR(20), dl_number VARCHAR(32),
  status ENUM('SUBMITTED','UNDER_REVIEW','APPROVED','REJECTED') DEFAULT 'SUBMITTED',
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  reviewed_by BIGINT, reviewed_at TIMESTAMP NULL,
  FOREIGN KEY (reviewed_by) REFERENCES users(id)
);

CREATE TABLE vendor_payouts (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  vendor_id BIGINT NOT NULL,
  period_start DATE, period_end DATE,
  orders_count INT, gross_paise INT, commission_paise INT, payout_paise INT,
  status ENUM('PENDING','PROCESSING','PAID') DEFAULT 'PENDING',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (vendor_id) REFERENCES vendors(id)
);
