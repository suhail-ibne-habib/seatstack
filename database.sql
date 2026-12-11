CREATE DATABASE IF NOT EXISTS seatstack
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE seatstack;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'counter') NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE destinations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bookings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  travel_date DATE NOT NULL,
  seat_number TINYINT UNSIGNED NOT NULL,
  destination_id INT UNSIGNED NOT NULL,
  passenger_name VARCHAR(100) NOT NULL,
  passenger_phone VARCHAR(20) NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  status ENUM('booked', 'cancelled') NOT NULL DEFAULT 'booked',
  booked_by INT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_bookings_travel_date (travel_date),
  INDEX idx_bookings_status (status),
  CONSTRAINT fk_bookings_destination
    FOREIGN KEY (destination_id) REFERENCES destinations (id),
  CONSTRAINT fk_bookings_booked_by
    FOREIGN KEY (booked_by) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Passwords: admin123 / counter123 (password_hash)
INSERT INTO users (name, username, password, role) VALUES
  ('Admin User', 'admin', '$2y$12$kBND7nT0SKwnDLUqXOKGPumWohqGioO0eqq472QoQbQtE9FOFD5Vu', 'admin'),
  ('Counter Staff', 'counter', '$2y$12$sBTDIE0DiL9EtO2JLaVty.hREAjs31ffB.e0c/pPBY//OvOQ/T99i', 'counter');

INSERT INTO destinations (name, price, is_active) VALUES
  ('Chittagong', 800.00, 1),
  ('Sylhet', 700.00, 1),
  ('Rajshahi', 650.00, 1),
  ('Khulna', 600.00, 1),
  ('Cox''s Bazar', 1000.00, 1);
