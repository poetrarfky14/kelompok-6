CREATE DATABASE haircare_db;
USE haircare_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  role ENUM('user','admin') DEFAULT 'user'
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  tanggal DATE,
  jam TIME,
  keluhan TEXT,
  status ENUM('pending','selesai') DEFAULT 'pending'
);

INSERT INTO users (nama,email,password,role)
VALUES (
  'Admin',
  'admin@haircare.com',
  '$2y$10$kZC8lR4Wh4E9J3GdYXg2xOQ7P5w5hEPlv5M0rOaWpl1mR7x3y1ZVa',
  'admin'
);
