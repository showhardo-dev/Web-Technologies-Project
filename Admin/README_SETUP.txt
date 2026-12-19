ANIMAL SHELTER MANAGEMENT SYSTEM - ADMIN FINAL LAB

INSTALL
1. Back up the existing Admin folder outside htdocs.
2. Extract Admin_Final_Ready.zip, then replace only the Admin folder in
   C:\xampp\htdocs\Web-Technologies-Project\
   Keep the same capitalization: Admin, Api, Controller, Model, Js, css.
   Do not replace or delete commonui, public_user, staff, volunteer or .git.
3. Start Apache and MySQL in XAMPP. Open http://localhost/phpmyadmin/.
   The project uses the ONE database animal_shelter_management_system.
   On a fresh PC, first import public_user/animal_shelter.sql (previously
   setup.sql), then volunteer/volunteer.sql and staff/sql/staff_tables.sql
   as applicable. On an existing PC, do not re-import these unnecessarily.
   Import Admin/sql/admin.sql. It creates only admin_users, without deleting
   or altering any existing table or including real login credentials.
4. Open http://localhost/Web-Technologies-Project/Admin/login.php
   First-time use on localhost shows Create Admin Account. Choose your own
   name, email and password (8+ characters, an uppercase letter and a digit).
   This initializes one admin user on the local database. Subsequent visits
   show Login. Each teammate initializes their own LOCAL database if needed.
5. In commonui/home.html set the Admin navigation link to
   <a href="../Admin/login.php">Admin</a>
   The other three role links must stay unchanged. Existing links to
   Admin/animal_records.php or manage_user.php also redirect to Login.
6. Verify root URL http://localhost/Web-Technologies-Project/ and Admin Home
   return link. Review Git status and stage only Admin and the common home
   link if changed, commit and push after testing.

LAB REQUIREMENTS
- PHP/HTML views retain the supplied Admin styling and logo. CSS and JS are
  external. Controller handles validation and processing; Model uses prepared
  database queries; Api returns JSON for AJAX lists/search/deletion.
- Eight CRUD database operations: add, list/search, edit and delete animals;
  add, list/search, edit and delete public users. Login and real report queries
  are additional database operations. No fake account status or arrival date.
- Uses shared public_animals and public_users, not duplicate tables.
  Public account categories are Donor, Adopter and Both. Admin, Staff and
  Volunteer accounts are separate role tables; the CRUD form does not create,
  edit or delete those privileged/role-specific accounts. New public accounts
  created here have blank address, Other preferred animal/housing, No pet
  experience; donation_interest matches the account type. Existing profile
  fields remain unchanged when editing apart from the explicit fields and
  donation_interest. Passwords are hashed; blank password on edit preserves it.
- Animal age accepts e.g. 3 Years or 6 Months. Animal IDs follow A001 format.
  Temperament and image URL match the existing public/staff schema.
  Optional blank image uses an existing demo image for Dog/Cat/Bird or none.
  Linked adoption/volunteer/care records protect animals from deletion.
  Public users with linked adoption/donation history cannot be deleted.
- Session protects admin pages and API; CSRF for write requests. Remember
  email cookie and last report type cookie contain no passwords.
- Reports count actual DB records. Status/type filters apply to the selected
  report. Date filters work for Adoption and Donation (created_at); other
  tables have no date column. Report history lasts for the admin session,
  not a database table. Report counts describe the records at generation time.

QUICK TEST (use NEW temporary records, not other members' records)
1. Login. Add animal A991, name Test Animal, Dog, breed Mixed, 2 Years, Male,
   Healthy, Friendly, Available. Search A991, edit breed, check that the animal
   appears in Public User and Staff. Delete A991 once no linked records exist.
2. Add a test public user with an unused email and password, then search and
   edit it. Test login in public_user, then delete the test user only if it has
   no linked history. Leave blank password on edit unless changing it.
3. Generate Animal and Adoption reports; confirm counts in phpMyAdmin.
4. Submit empty forms with JavaScript enabled and then disabled to verify
   PHP validation; turn JS back on. Network tab should show admin_api.php JSON.
5. Logout; open Admin/animal_records.php directly to verify login protection;
   login again and confirm remembered email if selected.

TEST LIMITATION
Original Public User schema and lab PDF were checked against this module.
JavaScript syntax and ZIP structure checked. PHP/MySQL execution was not
available in the preparation environment: perform the quick tests in XAMPP
before the final Git push. No other module, repository or DB was changed.
