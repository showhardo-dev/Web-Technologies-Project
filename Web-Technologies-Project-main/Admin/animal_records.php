<?php
require_once __DIR__ . "/Controller/AdminController.php";
$controller = new AdminController();
extract($controller->handleAnimalRecords());
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Animal Records</title>
    <link rel="stylesheet" href="css/admin.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <div class="page-container">
        <header class="page-header">
            <div class="logo">
                <img src="logo.png" alt="Animal Shelter Logo">
            </div>
            <div class="header-text">
                <h1>Animal Shelter Management System</h1>
                <p>Care • Protect • Give Them a Better Tomorrow</p>
            </div>
            <div class="paw-decoration">🐾</div>
        </header>

        <nav class="main-nav">
            <a href="../commonui/home.html">Home</a>
            <a href="manage_user.php">Manage Users</a>
            <a href="animal_records.php" class="active">Animal Records</a>
            <a href="view_reports.php">View Reports</a>
        </nav>

        <main class="content-container" id="admin-content">
            <h2>Manage Animal Records</h2>

            <section class="section-box">
                <h3>Add / Edit Animal Record</h3>
                <?php if ($successMsg): ?>
                    <div class="success-msg"><?= $successMsg ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="hidden" id="edit_id" name="edit_id" value="<?= htmlspecialchars($editId) ?>">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="animalid">Animal ID:</label>
                            <div style="width:100%;">
                                <input type="text" id="animalid" name="animalid" value="<?= htmlspecialchars($old['animalid']) ?>">
                                <span class="error-msg"><?= $errors['animalid'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="age">Age:</label>
                            <div style="width:100%;">
                                <input type="text" id="age" name="age" value="<?= htmlspecialchars($old['age']) ?>">
                                <span class="error-msg"><?= $errors['age'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="animalname">Name:</label>
                            <div style="width:100%;">
                                <input type="text" id="animalname" name="animalname" value="<?= htmlspecialchars($old['animalname']) ?>">
                                <span class="error-msg"><?= $errors['animalname'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="rescue-date">Date Arrived:</label>
                            <div style="width:100%;">
                                <input type="date" id="rescue-date" name="rescue_date" value="<?= htmlspecialchars($old['rescue_date']) ?>">
                                <span class="error-msg"><?= $errors['rescue_date'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="species">Species:</label>
                            <div style="width:100%;">
                                <select id="species" name="species">
                                    <option value="">Select Species</option>
                                    <?php foreach (["Dog", "Cat", "Bird", "Other"] as $sp): ?>
                                        <option value="<?= $sp ?>" <?= $old['species'] === $sp ? 'selected' : '' ?>><?= $sp ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="error-msg"><?= $errors['species'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="health">Health Status:</label>
                            <div style="width:100%;">
                                <select id="health" name="health">
                                    <option value="">Select Health Status</option>
                                    <?php foreach (["Healthy", "Needs Care", "Under Treatment"] as $hl): ?>
                                        <option value="<?= $hl ?>" <?= $old['health'] === $hl ? 'selected' : '' ?>><?= $hl ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="error-msg"><?= $errors['health'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="breed">Breed:</label>
                            <div style="width:100%;">
                                <input type="text" id="breed" name="breed" value="<?= htmlspecialchars($old['breed']) ?>">
                                <span class="error-msg"><?= $errors['breed'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="adoption">Adoption Status:</label>
                            <div style="width:100%;">
                                <select id="adoption" name="adoption">
                                    <?php foreach (["Available", "Adopted", "Not Available"] as $ad): ?>
                                        <option value="<?= $ad ?>" <?= $old['adoption'] === $ad ? 'selected' : '' ?>><?= $ad ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="error-msg"><?= $errors['adoption'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Gender:</label>
                            <div style="width:100%;">
                                <div class="option-group">
                                    <label><input type="radio" name="gender" value="Male" <?= $old['gender'] === 'Male' ? 'checked' : '' ?>> Male</label>
                                    <label><input type="radio" name="gender" value="Female" <?= $old['gender'] === 'Female' ? 'checked' : '' ?>> Female</label>
                                </div>
                                <span class="error-msg"><?= $errors['gender'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description">Description:</label>
                            <div style="width:100%;">
                                <textarea id="description" name="description" rows="3"><?= htmlspecialchars($old['description']) ?></textarea>
                                <span class="error-msg"><?= $errors['description'] ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="form-buttons">
                        <input type="submit" value="Save Record" class="primary-btn">
                        <input type="reset" value="Reset" class="secondary-btn">
                    </div>
                </form>
            </section>

            <section class="section-box">
                <h3>Animal Records List</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Animal ID</th><th>Name</th><th>Species</th><th>Breed</th>
                                <th>Gender</th><th>Age</th><th>Date Arrived</th><th>Health Status</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="animal-tbody"></tbody>
                    </table>
                </div>
            </section>
        </main>
        <footer class="page-footer">Animal Shelter Management System — Admin Panel</footer>
    </div>
    <script src="js/admin.js"></script>
</body>
</html>