CREATE DATABASE IF NOT EXISTS pharmacy_system;
USE pharmacy_system;


CREATE TABLE IF NOT EXISTS medications (
medication_id INT PRIMARY KEY AUTO_INCREMENT,
name VARCHAR(50) NOT NULL,
brand VARCHAR(50),
dosage_form VARCHAR(50),
strength VARCHAR(50),
manufacturer VARCHAR(60),
price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
stock_quantity INT NOT NULL DEFAULT 0,
expiry_date DATE,
reorder_level INT NOT NULL DEFAULT 0,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS prescriptions (
prescription_id INT PRIMARY KEY AUTO_INCREMENT,
medication_id INT NOT NULL,
date_issued DATE NOT NULL,
dosage VARCHAR(100),
quantity_prescribed INT NOT NULL,
duration INT,
instructions VARCHAR(255),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
CONSTRAINT fk_presc_med FOREIGN KEY (medication_id) REFERENCES medications(medication_id) ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS sales (
sale_id INT PRIMARY KEY AUTO_INCREMENT,
medication_id INT NOT NULL,
sale_date DATETIME NOT NULL,
quantity_sold INT NOT NULL,
price_per_unit DECIMAL(10,2) NOT NULL,
total_price DECIMAL(12,2) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
CONSTRAINT fk_sale_med FOREIGN KEY (medication_id) REFERENCES medications(medication_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS candidate (
id INT PRIMARY KEY AUTO_INCREMENT,
name VARCHAR(50) NOT NULL,
email VARCHAR(120) NOT NULL UNIQUE,
pass VARCHAR(255) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO medications (name, brand, dosage_form, strength, manufacturer, price, stock_quantity, expiry_date, reorder_level)
VALUES ('Paracetamol', 'ACE', 'Tablet', '500 mg', 'Square', 2.50, 200, '2026-12-31', 50);
