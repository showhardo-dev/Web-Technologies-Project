-- Import public_user/animal_shelter.sql first.
-- Adds only the admin authentication table. Existing group tables are untouched.
CREATE DATABASE IF NOT EXISTS animal_shelter_management_system CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE animal_shelter_management_system;
CREATE TABLE IF NOT EXISTS admin_users (
    admin_id INT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
