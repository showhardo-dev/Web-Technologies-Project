ANIMAL SHELTER MANAGEMENT SYSTEM - PUBLIC USER FINAL LAB
1. Back up your existing public_user folder outside htdocs. Keep your group Git repository.
2. Merge the supplied public_user folder into C:\xampp\htdocs\Web-Technologies-Project\ and replace matching files. Do not replace commonui, staff, volunteer or .git.
3. Start Apache and MySQL. Open http://localhost/phpmyadmin/ and import public_user/setup.sql. It preserves the existing public_users table and records.
4. Open http://localhost/Web-Technologies-Project/public_user/views/home.php
5. Enable browser JavaScript. Login using your existing registered email/password (or register a new unique email).
6. Test animal listing, search by Cat (Network tab should show animal_search.php with JSON), then choose Adopt Now. Fill address >=10 chars and reason >=20 chars. Submit, then edit and delete your own pending request. Submit a donation pledge and check history.
7. Logout, reopen Login: remembered email should remain if selected. Direct adoption/donation page should redirect to Login when logged out.
8. Disable JavaScript temporarily: submit empty registration/adoption/donation forms and check PHP errors. Re-enable JavaScript afterward.
9. Verify commonui/home.html has a Public User link to ../public_user/home.html or ../public_user/views/home.php. Other roles' links must remain. The old public_user HTML links redirect to PHP; group files were not provided and are not modified.
10. In your Git repository run git status, stage the public_user folder and any reviewed common home changes, commit, push. Do not commit private data dumps or credentials. setup.sql contains schema and public animal demo seed only.

MVC: models/db.php holds SQL, controllers validate and process, views display original HTML/CSS with PHP. 10 named operations: registration, login lookup, animal listing, animal AJAX search, adoption insert/read/update/delete, donation insert/read. Cookie stores email only; session stores user ID. Demo donation is not a payment. Animal image links are original remote URLs. Table names for animals/adoptions/donations use public_ prefix to avoid collision; coordinate with group staff schema for shared inventory/approval workflows. All account types can browse and submit requests/pledges, as original public-user role allowed; subtype is stored as preference. Local database credentials match XAMPP default. PHP lint and JS syntax checks performed; actual MariaDB/XAMPP tests must be run on your PC. No Git push or group integration claimed.
