-- Volunteer tables for the Animal Shelter Management System.
-- Import public_user/animal_shelter.sql FIRST: care records use its public_animals table.
-- No existing table is changed. No DROP or TRUNCATE.
CREATE DATABASE IF NOT EXISTS animal_shelter_management_system CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE animal_shelter_management_system;

CREATE TABLE IF NOT EXISTS volunteer_users (
    volunteer_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    address VARCHAR(500) NOT NULL,
    area_of_interest VARCHAR(50) NOT NULL,
    available_days VARCHAR(50) NOT NULL,
    preferred_time VARCHAR(20) NOT NULL,
    available_from DATE NOT NULL,
    experience VARCHAR(1000) NOT NULL DEFAULT '',
    emergency_name VARCHAR(100) NOT NULL,
    emergency_relation VARCHAR(50) NOT NULL,
    emergency_phone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS volunteer_tasks (
    task_id INT AUTO_INCREMENT PRIMARY KEY,
    volunteer_id INT NOT NULL,
    task_name VARCHAR(100) NOT NULL,
    task_date DATE NOT NULL,
    task_time TIME NOT NULL,
    task_status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (volunteer_id) REFERENCES volunteer_users(volunteer_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS volunteer_rescues (
    rescue_id INT AUTO_INCREMENT PRIMARY KEY,
    volunteer_id INT NOT NULL,
    reporter_name VARCHAR(100) NOT NULL,
    reporter_id VARCHAR(20) NOT NULL DEFAULT '',
    reporter_phone VARCHAR(20) NOT NULL,
    rescue_type VARCHAR(100) NOT NULL,
    location VARCHAR(200) NOT NULL,
    rescue_date DATE NOT NULL,
    rescue_time TIME NOT NULL,
    rescue_status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (volunteer_id) REFERENCES volunteer_users(volunteer_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS volunteer_care_records (
    care_id INT AUTO_INCREMENT PRIMARY KEY,
    volunteer_id INT NOT NULL,
    animal_id VARCHAR(10) NOT NULL,
    care_date DATE NOT NULL,
    food_provided VARCHAR(100) NOT NULL,
    health_condition VARCHAR(20) NOT NULL,
    care_notes VARCHAR(1000) NOT NULL,
    behavior VARCHAR(20) NOT NULL,
    behavior_details VARCHAR(1000) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (volunteer_id) REFERENCES volunteer_users(volunteer_id),
    FOREIGN KEY (animal_id) REFERENCES public_animals(animal_id)
) ENGINE=InnoDB;
