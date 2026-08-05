-- ================================================================
--  Masavu Restaurant Management System
--  Database Schema — MySQL / MariaDB

-- ================================================================

-- Create & select the database
CREATE DATABASE IF NOT EXISTS masavu_restaurant
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE masavu_restaurant;

-- ----------------------------------------------------------------
-- Disable FK checks during import so order doesn't matter
-- ----------------------------------------------------------------
SET FOREIGN_KEY_CHECKS = 0;


-- ================================================================
--  TABLE: categories
--  Stores Food / Drinks / Desserts and any custom categories.
-- ================================================================
CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(255) NOT NULL DEFAULT '',
  icon VARCHAR(60) NOT NULL DEFAULT 'bi-tag'   COMMENT 'Bootstrap Icons class e.g. bi-cup-straw',
  color VARCHAR(20) NOT NULL DEFAULT '#4527c9'  COMMENT 'Hex colour for UI accent',
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_category_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default categories
INSERT IGNORE INTO categories (name, description, icon, color, status) VALUES
  ('Food',     'Main meals and snacks',    'bi-egg-fried', '#f5a623', 'active'),
  ('Drinks',   'Hot and cold beverages',   'bi-cup-straw', '#17a2b8', 'active'),
  ('Desserts', 'Sweets and dessert items', 'bi-cake2',     '#e74c3c', 'active');


-- ================================================================
--  TABLE: products
--  Menu items that appear on the POS.
-- ================================================================
CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  category_id INT UNSIGNED NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT DEFAULT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  stock INT NOT NULL DEFAULT 0,
  image_path  VARCHAR(500) DEFAULT NULL  COMMENT 'Relative path or base64 data URI',
  status ENUM('active','inactive')  NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_product_category (category_id),
  KEY idx_product_status   (status),
  CONSTRAINT fk_product_category
    FOREIGN KEY (category_id) REFERENCES categories (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================
--  TABLE: restaurant_tables
--  Physical dining tables in the restaurant.
-- ================================================================
CREATE TABLE IF NOT EXISTS restaurant_tables (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  number SMALLINT UNSIGNED NOT NULL,
  capacity TINYINT UNSIGNED  NOT NULL DEFAULT 4,
  location VARCHAR(100) NOT NULL DEFAULT 'Indoor' COMMENT 'Indoor / Terrace / VIP etc.',
  status ENUM('available','occupied','reserved') NOT NULL DEFAULT 'available',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (id),
  UNIQUE KEY uq_table_number (number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default 8 tables
INSERT IGNORE INTO restaurant_tables (number, capacity, location, status) VALUES
  (1,4,'Indoor','available'),(2,4,'Indoor','available'),
  (3,6,'Indoor','available'),(4,2,'Indoor','available'),
  (5,4,'Terrace','available'),(6,4,'Terrace','available'),
  (7,8,'VIP','available'),(8,10,'VIP','available');


-- ================================================================
--  TABLE: roles
--  Staff roles (seeded — not usually changed at runtime).
-- ================================================================
CREATE TABLE IF NOT EXISTS roles (
  id TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(50)NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_role_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO roles (name) VALUES('admin'),('manager'),('cashier'),('waiter'),('chef');
SELECT * FROM roles;


-- ================================================================
--  TABLE: staff
--  All restaurant employees across every role.
-- ================================================================
CREATE TABLE IF NOT EXISTS staff (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  role_id TINYINT UNSIGNED  NOT NULL,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(150) DEFAULT NULL,
  phone VARCHAR(30) DEFAULT NULL,
  shift ENUM('Morning','Afternoon','Night') NOT NULL DEFAULT 'Morning',
  status ENUM('active','inactive')  NOT NULL DEFAULT 'active',
  join_date DATE DEFAULT NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_staff_email (email),
  KEY idx_staff_role   (role_id),
  KEY idx_staff_status (status),
  CONSTRAINT fk_staff_role
  FOREIGN KEY (role_id) REFERENCES roles (id)
  ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================
--  TABLE: users
--  Login credentials linked to staff records.
-- ================================================================
CREATE TABLE IF NOT EXISTS users (
id INT UNSIGNED NOT NULL AUTO_INCREMENT,
staff_id INT UNSIGNED DEFAULT NULL COMMENT 'NULL for system/super-admin',
username VARCHAR(80) NOT NULL,
password VARCHAR(255) NOT NULL COMMENT 'bcrypt hash',
is_active TINYINT(1) NOT NULL DEFAULT 1,
last_login DATETIME DEFAULT NULL,
created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

PRIMARY KEY (id),
UNIQUE KEY uq_username  (username),
KEY idx_user_staff (staff_id),
CONSTRAINT fk_user_staff
FOREIGN KEY (staff_id) REFERENCES staff (id)
ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================
--  TABLE: orders
--  Each POS transaction — one row per order.
-- ================================================================
CREATE TABLE IF NOT EXISTS orders (
id INT UNSIGNED NOT NULL AUTO_INCREMENT,
order_number VARCHAR(20) NOT NULL COMMENT 'Human-readable e.g. ORD-0001',
table_id INT UNSIGNED DEFAULT NULL COMMENT 'NULL for delivery/take-away',
staff_id INT UNSIGNED NOT NULL COMMENT 'Waiter or cashier who raised the order',
order_type ENUM('dine_in','take_away','delivery') NOT NULL DEFAULT 'dine_in',
status ENUM('pending','sent','cooking','ready','served','paid','cancelled')NOT NULL DEFAULT 'pending',
subtotal DECIMAL(12,2)NOT NULL DEFAULT 0.00,
tax_rate DECIMAL(5,2) NOT NULL DEFAULT 16.00  COMMENT 'Percentage at time of order',
tax_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
discount_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
total_amount    DECIMAL(12,2) NOT NULL DEFAULT 0.00,
notes TEXT DEFAULT NULL,
created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

PRIMARY KEY (id),
UNIQUE KEY uq_order_number (order_number),
KEY idx_order_table  (table_id),
KEY idx_order_staff  (staff_id),
KEY idx_order_status (status),
KEY idx_order_date   (created_at),
CONSTRAINT fk_order_table
FOREIGN KEY (table_id) REFERENCES restaurant_tables (id)
ON UPDATE CASCADE ON DELETE SET NULL,
CONSTRAINT fk_order_staff
FOREIGN KEY (staff_id) REFERENCES staff (id)
ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================
--  TABLE: order_items
--  Individual line items for each order.
-- ================================================================
CREATE TABLE IF NOT EXISTS order_items (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  product_name VARCHAR(150) NOT NULL  COMMENT 'Snapshot at time of order',
  unit_price  DECIMAL(10,2) NOT NULL,
  quantity SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  line_total  DECIMAL(12,2) NOT NULL,
  notes VARCHAR(255) DEFAULT NULL COMMENT 'e.g. no onions, extra spicy',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (id),
  KEY idx_item_order   (order_id),
  KEY idx_item_product (product_id),
  CONSTRAINT fk_item_order
  FOREIGN KEY (order_id) REFERENCES orders (id)
  ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_item_product
  FOREIGN KEY (product_id) REFERENCES products (id)
  ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================
--  TABLE: kitchen_orders
--  Kitchen display view — mirrors orders sent to the kitchen.
-- ================================================================
CREATE TABLE IF NOT EXISTS kitchen_orders (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id INT UNSIGNED      NOT NULL,
  status ENUM('new','cooking','ready','served') NOT NULL DEFAULT 'new',
  priority TINYINT UNSIGNED  NOT NULL DEFAULT 1  COMMENT '1=normal, 2=urgent',
  notes TEXT DEFAULT NULL,
  started_at DATETIME DEFAULT NULL COMMENT 'When chef started cooking',
  ready_at DATETIME DEFAULT NULL COMMENT 'When marked ready',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_kitchen_order  (order_id),
  KEY idx_kitchen_status (status),
  CONSTRAINT fk_kitchen_order
  FOREIGN KEY (order_id) REFERENCES orders (id)
  ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================
--  TABLE: payments
--  Payment record per order (supports split payments).
-- ================================================================
CREATE TABLE IF NOT EXISTS payments (
  id INT UNSIGNED      NOT NULL AUTO_INCREMENT,
  order_id INT UNSIGNED      NOT NULL,
  method ENUM('cash','card','mpesa','bank_transfer','other')NOT NULL DEFAULT 'cash',
  amount_paid     DECIMAL(12,2) NOT NULL,
  change_given DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  reference VARCHAR(100) DEFAULT NULL COMMENT 'M-Pesa code, card ref etc.',
  received_by INT UNSIGNED DEFAULT NULL COMMENT 'staff.id of cashier',
  paid_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_payment_order    (order_id),
  KEY idx_payment_received (received_by),
  CONSTRAINT fk_payment_order
  FOREIGN KEY (order_id) REFERENCES orders (id)
  ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_payment_staff
  FOREIGN KEY (received_by) REFERENCES staff (id)
  ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================
--  TABLE: stock_movements
--  Tracks every change to product stock (sold, restocked, adjusted).
-- ================================================================
CREATE TABLE IF NOT EXISTS stock_movements (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id INT UNSIGNED NOT NULL,
  type ENUM('sale','restock','adjustment','waste') NOT NULL,
  quantity INT NOT NULL COMMENT 'Positive = added, negative = removed',
  stock_after INT NOT NULL COMMENT 'Stock level after this movement',
  reason VARCHAR(255) DEFAULT NULL,
  created_by  INT UNSIGNED DEFAULT NULL COMMENT 'staff.id',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_stock_product (product_id),
  KEY idx_stock_type    (type),
  CONSTRAINT fk_stock_product
  FOREIGN KEY (product_id) REFERENCES products (id)
  ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_stock_staff
  FOREIGN KEY (created_by) REFERENCES staff (id)
  ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================
--  TABLE: settings
--  Key-value store for application configuration.
-- ================================================================
CREATE TABLE IF NOT EXISTS settings (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  setting_key VARCHAR(100) NOT NULL,
  value TEXT DEFAULT NULL,
  updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_setting_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default settings
INSERT IGNORE INTO settings (setting_key, value) VALUES
  ('restaurant_name',  'Masavu Restaurant'),
  ('tagline', 'Think of it, we develop it.'),
  ('currency', 'KES'),
  ('tax_rate', '16'),
  ('receipt_footer', 'Thank you for dining with us!'),
  ('low_stock_threshold', '5'),
  ('date_format', 'DD/MM/YYYY'),
  ('time_format', '12h'),
  ('language', 'en');


-- ================================================================
--  VIEWS — useful shortcuts for reporting
-- ================================================================

-- Daily revenue summary-----
CREATE OR REPLACE VIEW vw_daily_revenue AS
SELECT DATE(o.created_at) AS order_date,
  COUNT(o.id) AS total_orders,
  SUM(o.subtotal) AS subtotal,
  SUM(o.tax_amount) AS tax,
  SUM(o.total_amount) AS total_revenue,
  SUM(oi.quantity) AS items_sold
FROM orders o
JOIN order_items oi ON oi.order_id = o.id
WHERE o.status NOT IN ('cancelled')
GROUP BY DATE(o.created_at);

-- Top selling products--
CREATE OR REPLACE VIEW vw_top_products AS
SELECT
  p.id,
  p.name,
  c.name AS category,
  SUM(oi.quantity) AS total_qty_sold,
  SUM(oi.line_total) AS total_revenue
FROM order_items oi
JOIN products p ON p.id = oi.product_id
JOIN categories c ON c.id = p.category_id
JOIN orders o ON o.id = oi.order_id
WHERE o.status NOT IN ('cancelled')
GROUP BY p.id, p.name, c.name
ORDER BY total_qty_sold DESC;

-- Current order summary
CREATE OR REPLACE VIEW vw_active_orders AS
SELECT
  o.id,
  o.order_number,
  rt.number AS table_number,
  rt.location,
  s.full_name AS waiter,
  o.order_type,
  o.status,
  o.total_amount,
  o.created_at,
  TIMESTAMPDIFF(MINUTE, o.created_at, NOW()) AS minutes_elapsed
FROM orders o
LEFT JOIN restaurant_tables rt ON rt.id = o.table_id
JOIN staff s ON s.id = o.staff_id
WHERE o.status NOT IN ('paid','cancelled')
ORDER BY o.created_at ASC;


-- ================================================================
--  Re-enable FK checks
-- ================================================================
SET FOREIGN_KEY_CHECKS = 1;

-- ================================================================
--  Done! Tables created:
--    categories, products, restaurant_tables, roles, staff,
--    users, orders, order_items, kitchen_orders, payments,
--    stock_movements, settings
--  Views created:
--    vw_daily_revenue, vw_top_products, vw_active_orders
-- ================================================================
