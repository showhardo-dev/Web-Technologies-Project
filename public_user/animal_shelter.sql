CREATE DATABASE IF NOT EXISTS animal_shelter_management_system CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE animal_shelter_management_system;
-- Existing registration records are preserved. No DROP or TRUNCATE.
CREATE TABLE IF NOT EXISTS public_users (
 user_id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(100) NOT NULL, email VARCHAR(100) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL, phone VARCHAR(20) NOT NULL, address TEXT, user_type VARCHAR(20) NOT NULL,
 preferred_animal VARCHAR(20) NOT NULL, pet_experience VARCHAR(10) NOT NULL, housing_type VARCHAR(30) NOT NULL,
 donation_interest TINYINT DEFAULT 0
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS public_animals (
 animal_id VARCHAR(10) PRIMARY KEY, animal_name VARCHAR(100) NOT NULL, animal_type VARCHAR(20) NOT NULL,
 breed VARCHAR(100) NOT NULL, age VARCHAR(30) NOT NULL, gender VARCHAR(20) NOT NULL, health VARCHAR(40) NOT NULL,
 temperament VARCHAR(50) NOT NULL, status VARCHAR(20) NOT NULL DEFAULT 'Available', image_url VARCHAR(500) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS public_adoption_requests (
 request_id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, animal_id VARCHAR(10) NOT NULL,
 adopter_name VARCHAR(100) NOT NULL, adopter_email VARCHAR(100) NOT NULL, adopter_phone VARCHAR(20) NOT NULL,
 adopter_address TEXT NOT NULL, housing_type VARCHAR(30) NOT NULL, adoption_pet_experience VARCHAR(10) NOT NULL,
 adoption_reason TEXT NOT NULL, status VARCHAR(20) NOT NULL DEFAULT 'Pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES public_users(user_id), FOREIGN KEY (animal_id) REFERENCES public_animals(animal_id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS public_donations (
 donation_id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, donor_name VARCHAR(100) NOT NULL,
 donor_email VARCHAR(100) NOT NULL, donor_phone VARCHAR(20) NOT NULL, donation_type VARCHAR(30) NOT NULL,
 amount_quantity VARCHAR(100) NOT NULL, payment_method VARCHAR(20) NOT NULL, description TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (user_id) REFERENCES public_users(user_id)
) ENGINE=InnoDB;
-- Seed the six animals from the original HTML. Re-import does not overwrite them.
INSERT IGNORE INTO public_animals (animal_id,animal_name,animal_type,breed,age,gender,health,temperament,status,image_url) VALUES
('A001','Buddy','Dog','Golden Retriever','3 Years','Male','Healthy','Friendly','Available','https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=700&q=80'),
('A002','Luna','Cat','Persian','2 Years','Female','Healthy','Calm','Available','https://images.unsplash.com/photo-1574158622682-e40e69881006?auto=format&fit=crop&w=700&q=80'),
('A003','Max','Dog','Beagle','1 Year','Male','Healthy','Playful','Available','https://images.unsplash.com/photo-1558788353-f76d92427f16?auto=format&fit=crop&w=700&q=80'),
('A004','Milo','Cat','Domestic Shorthair','4 Years','Male','Healthy','Gentle','Available','https://images.unsplash.com/photo-1518791841217-8f162f1e1131?auto=format&fit=crop&w=700&q=80'),
('A005','Rio','Bird','Parrot','2 Years','Male','Healthy','Social','Available','https://images.unsplash.com/photo-1544923408-75c5cef46f14?auto=format&fit=crop&w=700&q=80'),
('A006','Bella','Cat','British Shorthair','3 Years','Female','Healthy','Quiet','Available','https://images.unsplash.com/photo-1495360010541-f48722b34f7d?auto=format&fit=crop&w=700&q=80');
