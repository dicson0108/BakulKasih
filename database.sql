-- Re-importing this script drops requests and resets stock to demo quantities.
CREATE DATABASE IF NOT EXISTS bakul_kasih CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bakul_kasih;

DROP TABLE IF EXISTS client_requests;
DROP TABLE IF EXISTS food_items;

CREATE TABLE food_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    quantity_available INT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE client_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(15) NOT NULL,
    item_id INT NOT NULL,
    requested_quantity INT UNSIGNED NOT NULL,
    pickup_date DATE NOT NULL,
    CONSTRAINT fk_request_item FOREIGN KEY (item_id) REFERENCES food_items(item_id)
) ENGINE=InnoDB;

INSERT INTO food_items (item_name, quantity_available) VALUES
    ('Rice', 56),
    ('Cooking Oil', 53),
    ('Canned Sardines', 4),
    ('Instant Noodles', 70),
    ('Milk Powder', 0);
