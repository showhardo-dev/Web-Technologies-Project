ANIMAL SHELTER MANAGEMENT SYSTEM
PUBLIC USER - FINAL LAB

SETUP INSTRUCTIONS

1. Place the project folder inside C:\xampp\htdocs\.
2. Start Apache and MySQL from XAMPP.
3. Open http://localhost/phpmyadmin/
4. Import public_user/animal_shelter.sql.
5. Database name: animal_shelter_management_system
6. Open the Common Home Page:
   http://localhost/Web-Technologies-Project/commonui/home.html
7. Select Donor / Adopter.
8. Register a new account or log in.

DATABASE TABLES

1. public_users
2. public_animals
3. public_adoption_requests
4. public_donations

DATABASE OPERATIONS

1. User Registration
2. User Login
3. Display Available Animals
4. Search Animals
5. Submit Adoption Request
6. View Adoption Requests
7. Edit Pending Adoption Request
8. Delete Pending Adoption Request
9. Submit Donation
10. View Donation History

TECHNOLOGIES USED

- HTML
- External CSS
- JavaScript
- PHP Validation
- MVC Architecture
- MySQL Database
- CRUD Operations
- Session
- Cookie
- AJAX
- JSON

MVC STRUCTURE

models/      - Database connection and SQL operations
views/       - User interface
controllers/ - Validation and application logic
css/         - Stylesheets
js/          - JavaScript files

GROUP DATABASE INSTRUCTIONS

All members should use the same database name:
animal_shelter_management_system

Members can create additional tables in this database.
Coordinate shared tables and schema changes before
modifying existing tables.

The SQL file contains table structures and demo animal
records only.

Donation submission records a pledge, not a real payment.

GIT SUBMISSION

Commit and push the updated project files to the group
Git repository. Do not upload private user data.