<?php
require_once __DIR__ . "/Controller/AdminController.php";
$controller = new AdminController();
extract($controller->handleAnimalRecords());
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?= adminEscape(adminCsrf()) ?>">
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
            <form method="post" action="logout.php" class="logout-form"><input type="hidden" name="csrf" value="<?= adminEscape(adminCsrf()) ?>"><button type="submit" class="secondary-btn">Logout</button></form>
        </nav>

        <main class="content-container" id="admin-content">
            <h2>Manage Animal Records</h2>

            <section class="section-box">
                <h3>Add / Edit Animal Record</h3>
                <?php if ($successMsg): ?>
                    <div class="success-msg"><?= adminEscape($successMsg) ?></div>
                <?php endif; ?>

                <?php if ($formError): ?><p class="error-msg form-error"><?= adminEscape($formError) ?></p><?php endif; ?>
                <form method="POST" action="" id="record-form">
                    <input type="hidden" name="csrf" value="<?= adminEscape(adminCsrf()) ?>">
                    <input type="hidden" id="edit_id" name="edit_id" value="<?= htmlspecialchars($editId) ?>">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="animalid">Animal ID:</label>
                            <div class="field-input">
                                <input type="text" id="animalid" name="animalid" maxlength="4" <?= $editId !== '' ? 'readonly' : '' ?> value="<?= htmlspecialchars($old['animalid']) ?>">
                                <span class="error-msg"><?= $errors['animalid'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="age">Age:</label>
                            <div class="field-input">
                                <input type="text" maxlength="30" placeholder="3 Years" id="age" name="age" value="<?= htmlspecialchars($old['age']) ?>">
                                <span class="error-msg"><?= $errors['age'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="animalname">Name:</label>
                            <div class="field-input">
                                <input type="text" id="animalname" name="animalname" value="<?= htmlspecialchars($old['animalname']) ?>">
                                <span class="error-msg"><?= $errors['animalname'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="image_url">Image URL (optional):</label>
                            <div class="field-input">
                                <input type="text" id="image_url" name="image_url" value="<?= htmlspecialchars($old['image_url']) ?>">
                                <span class="error-msg"><?= $errors['image_url'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="species">Species:</label>
                            <div class="field-input">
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
                            <div class="field-input">
                                <input type="text" id="health" name="health" list="health-options" maxlength="40" value="<?= adminEscape($old['health']) ?>">
                                <datalist id="health-options"><option value="Healthy"><option value="Needs Care"><option value="Under Treatment"></datalist>
                                <span class="error-msg"><?= $errors['health'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="breed">Breed:</label>
                            <div class="field-input">
                                <input type="text" id="breed" name="breed" value="<?= htmlspecialchars($old['breed']) ?>">
                                <span class="error-msg"><?= $errors['breed'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="adoption">Adoption Status:</label>
                            <div class="field-input">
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
                            <div class="field-input">
                                <div class="option-group">
                                    <label><input type="radio" name="gender" value="Male" <?= $old['gender'] === 'Male' ? 'checked' : '' ?>> Male</label>
                                    <label><input type="radio" name="gender" value="Female" <?= $old['gender'] === 'Female' ? 'checked' : '' ?>> Female</label>
                                </div>
                                <span class="error-msg"><?= $errors['gender'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="temperament">Temperament:</label>
                            <div class="field-input">
                                <textarea id="temperament" name="temperament" rows="2" maxlength="50"><?= htmlspecialchars($old['temperament']) ?></textarea>
                                <span class="error-msg"><?= $errors['temperament'] ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="form-buttons">
                        <input type="submit" value="Save Record" class="primary-btn">
                        <input type="button" id="clear-form" value="Reset" class="secondary-btn">
                    </div>
                </form>
            </section>

            <section class="section-box">
                <h3>Animal Records List</h3>
                <label class="list-search">Search: <input type="search" id="record-search" placeholder="ID, name, species or breed"></label>
                <noscript><p class="small-note">Enable JavaScript to load, search, edit and delete records.</p></noscript>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Animal ID</th><th>Name</th><th>Species</th><th>Breed</th>
                                <th>Gender</th><th>Age</th><th>Adoption Status</th><th>Health Status</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="animal-tbody"></tbody>
                    </table>
                </div>
            </section>
        </main>
        <footer class="page-footer">Animal Shelter Management System — Admin Panel</footer>
    </div>
    <script src="Js/admin.js"></script>
</body>
</html>