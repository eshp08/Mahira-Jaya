CREATE TABLE IF NOT EXISTS users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 username VARCHAR(60) NOT NULL UNIQUE,
 email VARCHAR(190) NULL UNIQUE,
 profile_photo_url VARCHAR(1000) NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('owner','operator') NOT NULL DEFAULT 'operator',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_user_role_active(role,is_active)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(80) NOT NULL UNIQUE,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 code VARCHAR(40) NOT NULL UNIQUE,
 name VARCHAR(160) NOT NULL,
 category_id BIGINT UNSIGNED NULL,
 unit VARCHAR(30) NOT NULL DEFAULT 'pcs',
 buy_price DECIMAL(14,2) NOT NULL DEFAULT 0,
 sell_price DECIMAL(14,2) NOT NULL DEFAULT 0,
 stock DECIMAL(14,3) NOT NULL DEFAULT 0,
 min_stock DECIMAL(14,3) NOT NULL DEFAULT 0,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 description TEXT NULL,
 image_url VARCHAR(1000) NULL,
 is_featured TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_products_category FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL,
 INDEX idx_products_name(name),
 INDEX idx_products_active_stock(is_active,stock,min_stock)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sales (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 invoice_no VARCHAR(40) NOT NULL UNIQUE,
 user_id BIGINT UNSIGNED NOT NULL,
 payment_method ENUM('tunai','transfer','qris') NOT NULL,
 amount_paid DECIMAL(14,2) NULL,
 change_amount DECIMAL(14,2) NULL,
 total DECIMAL(14,2) NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_sales_user FOREIGN KEY(user_id) REFERENCES users(id),
 INDEX idx_sales_created(created_at),
 INDEX idx_sales_payment(payment_method)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sale_details (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 sale_id BIGINT UNSIGNED NOT NULL,
 product_id BIGINT UNSIGNED NOT NULL,
 product_name VARCHAR(160) NOT NULL,
 quantity DECIMAL(14,3) NOT NULL,
 unit_price DECIMAL(14,2) NOT NULL,
 cost_price DECIMAL(14,2) NOT NULL,
 subtotal DECIMAL(14,2) NOT NULL,
 CONSTRAINT fk_sale_details_sale FOREIGN KEY(sale_id) REFERENCES sales(id),
 CONSTRAINT fk_sale_details_product FOREIGN KEY(product_id) REFERENCES products(id),
 INDEX idx_sale_details_sale(sale_id),
 INDEX idx_sale_details_product(product_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS purchases (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 purchase_no VARCHAR(40) NOT NULL UNIQUE,
 user_id BIGINT UNSIGNED NOT NULL,
 supplier_name VARCHAR(160) NULL,
 notes TEXT NULL,
 total DECIMAL(14,2) NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_purchases_user FOREIGN KEY(user_id) REFERENCES users(id),
 INDEX idx_purchases_created(created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS purchase_details (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 purchase_id BIGINT UNSIGNED NOT NULL,
 product_id BIGINT UNSIGNED NOT NULL,
 product_name VARCHAR(160) NOT NULL,
 quantity DECIMAL(14,3) NOT NULL,
 unit_cost DECIMAL(14,2) NOT NULL,
 subtotal DECIMAL(14,2) NOT NULL,
 CONSTRAINT fk_purchase_details_purchase FOREIGN KEY(purchase_id) REFERENCES purchases(id),
 CONSTRAINT fk_purchase_details_product FOREIGN KEY(product_id) REFERENCES products(id),
 INDEX idx_purchase_details_purchase(purchase_id),
 INDEX idx_purchase_details_product(product_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS stock_movements (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 product_id BIGINT UNSIGNED NOT NULL,
 user_id BIGINT UNSIGNED NULL,
 movement_type ENUM('initial','sale','purchase','adjustment','order','order_cancel') NOT NULL,
 quantity_change DECIMAL(14,3) NOT NULL,
 stock_before DECIMAL(14,3) NOT NULL,
 stock_after DECIMAL(14,3) NOT NULL,
 reference_type VARCHAR(30) NULL,
 reference_id BIGINT UNSIGNED NULL,
 reason VARCHAR(255) NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_stock_product FOREIGN KEY(product_id) REFERENCES products(id),
 CONSTRAINT fk_stock_user FOREIGN KEY(user_id) REFERENCES users(id),
 INDEX idx_stock_product_date(product_id,created_at),
 INDEX idx_stock_reference(reference_type,reference_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS audit_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NULL,
 action VARCHAR(80) NOT NULL,
 entity_type VARCHAR(80) NOT NULL,
 entity_id BIGINT UNSIGNED NULL,
 details TEXT NULL,
 ip_address VARCHAR(45) NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_audit_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL,
 INDEX idx_audit_date(created_at),
 INDEX idx_audit_entity(entity_type,entity_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS app_settings (
 setting_key VARCHAR(100) PRIMARY KEY,
 setting_value TEXT NULL,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS buyer_accounts (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 profile_photo_url VARCHAR(1000) NULL,
 password_hash VARCHAR(255) NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS password_reset_tokens (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 account_type ENUM('buyer','staff') NOT NULL,
 account_id BIGINT UNSIGNED NOT NULL,
 email VARCHAR(190) NOT NULL,
 token_hash CHAR(64) NOT NULL UNIQUE,
 expires_at DATETIME NOT NULL,
 used_at DATETIME NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_password_reset_account(account_type,account_id,used_at),
 INDEX idx_password_reset_expiry(expires_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS password_reset_requests (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 ip_address VARCHAR(45) NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_password_reset_request_ip(ip_address,created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS store_orders (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 customer_id BIGINT UNSIGNED NULL,
 order_no VARCHAR(40) NOT NULL UNIQUE,
 customer_name VARCHAR(120) NOT NULL,
 customer_phone VARCHAR(30) NOT NULL,
 delivery_address TEXT NOT NULL,
 customer_note VARCHAR(1000) NULL,
 payment_method ENUM('cod','transfer','qris') NOT NULL,
 status ENUM('pending','confirmed','preparing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',
 total DECIMAL(14,2) NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_store_orders_customer FOREIGN KEY(customer_id) REFERENCES buyer_accounts(id) ON DELETE SET NULL,
 INDEX idx_store_orders_status_created(status,created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS store_order_details (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_id BIGINT UNSIGNED NOT NULL,
 product_id BIGINT UNSIGNED NOT NULL,
 product_name VARCHAR(160) NOT NULL,
 quantity DECIMAL(14,3) NOT NULL,
 unit_price DECIMAL(14,2) NOT NULL,
 cost_price DECIMAL(14,2) NOT NULL,
 subtotal DECIMAL(14,2) NOT NULL,
 CONSTRAINT fk_store_order_details_order FOREIGN KEY(order_id) REFERENCES store_orders(id),
 CONSTRAINT fk_store_order_details_product FOREIGN KEY(product_id) REFERENCES products(id),
 INDEX idx_store_order_details_order(order_id)
) ENGINE=InnoDB;

INSERT IGNORE INTO app_settings(setting_key,setting_value) VALUES
('store_name','Mahira Jaya'),
('store_tagline','Belanja mudah di toko kami'),
('store_accent','#4b78c8'),
('store_announcement','Selamat datang di toko kami'),
('store_hero_title','Belanja pilihan terbaik, langsung dari toko kami'),
('store_hero_text','Temukan produk favorit Anda dengan mudah dan nyaman.'),
('store_phone',''),
('store_footer','Mahira Jaya'),
('theme_default','light');
