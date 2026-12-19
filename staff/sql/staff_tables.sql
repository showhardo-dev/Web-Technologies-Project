CREATE DATABASE IF NOT EXISTS animal_shelter_management_system CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE animal_shelter_management_system;

CREATE TABLE IF NOT EXISTS staff_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    staff_code VARCHAR(10) NOT NULL UNIQUE,
    designation VARCHAR(40) NOT NULL,
    shift VARCHAR(10) NOT NULL,
    joining_date DATE NOT NULL,
    experience INT NOT NULL,
    nid VARCHAR(17) NOT NULL,
    emergency_contact VARCHAR(20) NOT NULL,
    work_areas VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS staff_inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(30) NOT NULL,
    quantity INT NOT NULL,
    storage_location VARCHAR(100) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS staff_care_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    animal_id VARCHAR(10) NOT NULL,
    staff_id INT NOT NULL,
    care_status VARCHAR(20) NOT NULL,
    care_notes TEXT NOT NULL,
    care_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (animal_id) REFERENCES public_animals(animal_id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES staff_users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO staff_users (full_name, email, password, phone, staff_code, designation, shift, joining_date, experience, nid, emergency_contact, work_areas, address) VALUES
('Karim Hasan', 'staff@shelter.com', '$2y$10$FpsZVC/oLviNYSIbSg3LHeSTJLSFhHnDiF6R2Vu6EhUHsccf.UIiy', '01722222222', 'STF-1001', 'Shelter Manager', 'Morning', '2024-03-01', 3, '1234567890', '01833333333', 'Animal Care,Adoption Requests,Inventory', 'House 12, Road 5, Dhanmondi, Dhaka');
