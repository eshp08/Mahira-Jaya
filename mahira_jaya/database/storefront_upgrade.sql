USE mahira_jaya;

ALTER TABLE products
 ADD COLUMN description TEXT NULL,
 ADD COLUMN image_url VARCHAR(1000) NULL,
 ADD COLUMN is_featured TINYINT(1) NOT NULL DEFAULT 0;

ALTER TABLE stock_movements
 MODIFY COLUMN user_id BIGINT UNSIGNED NULL,
 MODIFY COLUMN movement_type ENUM('initial','sale','purchase','adjustment','order','order_cancel') NOT NULL;

CREATE TABLE store_orders (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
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
 INDEX idx_store_orders_status_created(status,created_at)
) ENGINE=InnoDB;

CREATE TABLE store_order_details (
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
('store_tagline','Belanja mudah di toko kami'),
('store_accent','#4b78c8'),
('store_announcement','Selamat datang di toko kami'),
('store_hero_title','Belanja pilihan terbaik, langsung dari toko kami'),
('store_hero_text','Temukan produk favorit Anda dengan mudah dan nyaman.'),
('store_phone',''),
('store_footer','Mahira Jaya');
