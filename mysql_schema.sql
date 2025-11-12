-- Drop table if it exists to allow fresh creation
DROP TABLE IF EXISTS `products`;

CREATE TABLE `products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `product_name` VARCHAR(255) NOT NULL UNIQUE,
    `product_key` VARCHAR(50) UNIQUE,
    `price_usd` DECIMAL(10, 2) NOT NULL,
    `stock_quantity` INT NOT NULL DEFAULT 0,
    `is_available` BOOLEAN NOT NULL DEFAULT 1,
    `last_synced_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE INDEX idx_product_name ON `products` (product_name);
CREATE INDEX idx_product_key ON `products` (product_key);

INSERT INTO `products` (product_name, product_key, price_usd, stock_quantity, is_available) VALUES
('Sodium Chloride', 'SALT', 12.50, 500, 1),
('Potassium Permanganate', 'KMnO4', 45.99, 120, 1),
('Sulfuric Acid', 'H2SO4', 78.00, 0, 0),
('Deionized Water', 'DIH2O', 5.00, 9999, 1);
