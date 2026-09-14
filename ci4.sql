CREATE DATABASE IF NOT EXISTS ci4;

USE ci4;

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    created_at DATETIME NOT NULL
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    created_at DATETIME NOT NULL
);

INSERT INTO customers
(full_name, email, phone, created_at)
VALUES
('Jose Rizal', 'Rizal@gmail.com', '09123456789', '2026-09-01 09:00:00'),
('Antonio Luna', 'Luna@gmail.com', '09234567890', '2026-09-02 10:00:00'),
('Maria Clara', 'Clara@gmail.com', '09345678901', '2026-09-03 11:00:00'),
('Samuel Pogi', 'Pogi@gmail.com', '09456789012', '2026-09-04 12:00:00'),
('Goyo', 'Goyo@gmail.com', '09567890123', '2026-09-05 13:00:00');

INSERT INTO users
(username, full_name, created_at)
VALUES
('jose123', 'Jose Rizal', '2026-09-01 09:00:00'),
('luna456', 'Antonio Luna', '2026-09-02 10:00:00'),
('maria789', 'Maria Clara', '2026-09-03 11:00:00'),
('samuel101', 'Samuel Pogi', '2026-09-04 12:00:00'),
('goyo202', 'Goyo', '2026-09-05 13:00:00');