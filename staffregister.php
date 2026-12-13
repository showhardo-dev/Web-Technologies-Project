<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Registration - Animal Shelter Management System</title>
    <link rel="stylesheet" href="css/staff-panel-style.css">
</head>
<body id="top">

    <header class="site-header">
        <h1 id="logo">Animal Shelter Management System</h1>
        <p class="tagline">Saving Animals, Supporting Life</p>
    </header>

    <nav class="navbar">
        <ul>
            <li><a href="../commonui/index.html">Home</a></li>
            <li><a href="../commonui/login.html">Login</a></li>
            <li><a href="staffregister.html" class="active">Staff Registration</a></li>
        </ul>
    </nav>

    <main class="container">
        <div class="form-container">
            <h2>Staff / Shelter Manager Registration</h2>
            <p style="text-align:center;">Create your staff account to manage animal care, adoption requests and inventory.</p>

            <form id="staffRegisterForm" action="staffregister.php" method="post" enctype="multipart/form-data" novalidate>                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="full_name" placeholder="e.g. Rahim Uddin">
                    <div class="error" id="err-fullName"></div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="text" id="email" name="email" placeholder="e.g. staff@gmail.com">
                    <div class="error" id="err-email"></div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" placeholder="017XXXXXXXX">
                    <div class="error" id="err-phone"></div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="At least 6 characters with a number">
                    <div class="error" id="err-password"></div>
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" id="confirmPassword" name="confirm_password">
                    <div class="error" id="err-confirmPassword"></div>
                </div>

                <div class="form-group">
                    <label><input type="checkbox" id="showPassword"> Show passwords</label>
                </div>

                <div class="form-group">
                    <label for="staffId">Staff ID</label>
                    <input type="text" id="staffId" name="staff_id" placeholder="e.g. STF-1001">
                    <div class="error" id="err-staffId"></div>
                </div>

                <div class="form-group">
                    <label for="designation">Designation</label>
                    <select id="designation" name="designation">
                        <option value="">-- Select Designation --</option>
                        <option value="Shelter Manager">Shelter Manager</option>
                        <option value="Assistant Manager">Assistant Manager</option>
                        <option value="Care Coordinator">Care Coordinator</option>
                        <option value="Adoption Officer">Adoption Officer</option>
                        <option value="Inventory Officer">Inventory Officer</option>
                    </select>
                    <div class="error" id="err-designation"></div>
                </div>

                <div class="form-group">
                    <label>Work Shift</label>
                    <div class="inline-options">
                        <label><input type="radio" name="shift" value="Morning"> Morning</label>
                        <label><input type="radio" name="shift" value="Evening"> Evening</label>
                        <label><input type="radio" name="shift" value="Night"> Night</label>
                    </div>
                    <div class="error" id="err-shift"></div>
                </div>

                <div class="form-group">
                    <label for="joiningDate">Joining Date</label>
                    <input type="date" id="joiningDate" name="joining_date">
                    <div class="error" id="err-joiningDate"></div>
                </div>

                <div class="form-group">
                    <label for="experience">Years of Experience</label>
                    <input type="number" id="experience" name="experience" placeholder="e.g. 3">
                    <div class="error" id="err-experience"></div>
                </div>

                <div class="form-group">
                    <label for="nid">National ID (NID) Number</label>
                    <input type="text" id="nid" name="nid" placeholder="10, 13 or 17 digits">
                    <div class="error" id="err-nid"></div>
                </div>

                <div class="form-group">
                    <label for="emergencyContact">Emergency Contact Number</label>
                    <input type="text" id="emergencyContact" name="emergency_contact" placeholder="018XXXXXXXX">
                    <div class="error" id="err-emergencyContact"></div>
                </div>

                <div class="form-group">
                    <label>Responsible Work Areas</label>
                    <div class="inline-options">
                        <label><input type="checkbox" name="workArea[]" value="Animal Care"> Animal Care</label>
                        <label><input type="checkbox" name="workArea" value="Adoption Requests"> Adoption Requests</label>
                        <label><input type="checkbox" name="workArea" value="Inventory"> Inventory</label>
                    </div>
                    <div class="error" id="err-workArea"></div>
                </div>

                <div class="form-group">
                    <label for="address">Present Address</label>
                    <textarea id="address" name="address" rows="3" placeholder="House, road, area, city"></textarea>
                    <div class="error" id="err-address"></div>
                </div>

                <div class="form-group">
                    <label for="photo">Profile Photo (optional)</label>
                    <input type="file" id="photo" name="photo" accept="image/*">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn">Register</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                </div>

                <div id="formResult" class="result-box"></div>
            </form>

            <p class="back-link"><a href="../commonui/login.html">Already have an account? Login</a></p>
        </div>
    </main>

    <footer class="site-footer">
        <p>Animal Shelter Management System</p>
        <p>Caring for Animals, Building Hope</p>
    </footer>

    <a href="#top" class="back-to-top">&uarr; Top</a>

    <script src="js/staff-registration-validation.js"></script>
</body>
</html>
