CREATE DATABASE IF NOT EXISTS barber_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE barber_shop;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS barbers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialty VARCHAR(100),
    is_active TINYINT(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    duration_minutes INT DEFAULT 30,
    icon VARCHAR(10) DEFAULT '✂️',
    is_active TINYINT(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barber_id INT NOT NULL,
    service_id INT NOT NULL,
    client_name VARCHAR(100) NOT NULL,
    client_phone VARCHAR(20) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    notes TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (barber_id) REFERENCES barbers(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

INSERT INTO admins (username, password, full_name) VALUES
('admin', '$2y$10$tUiY2Mo6FrKa57dSh7LWEe/Oqa0r5pVqX5T5Zwzcpcz7uUauRZw3q', 'Administrator');

INSERT INTO barbers (name, specialty) VALUES
('Ardi Krasniqi', 'Prerje Klasike & Fade'),
('Blerim Hoxha', 'Barbë & Stilim'),
('Erion Dervishi', 'Prerje Fëmijësh & Modern');

INSERT INTO services (name, price, duration_minutes, icon) VALUES
('Prerje Flokësh', 5.00, 30, '✂️'),
('Fade', 7.00, 35, '💈'),
('Prerje + Rregullim Bari', 10.00, 45, '🧔'),
('Rregullim Bari', 5.00, 20, '🧔'),
('Prerje Fëmijësh', 3.00, 20, '👦'),
('Ngjyrosje Flokësh', 15.00, 60, '🎨');
