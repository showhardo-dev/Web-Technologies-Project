<?php
require_once __DIR__ . "/Controller/AdminController.php";
$controller = new AdminController();
extract($controller->handleManageUser());
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?= adminEscape(adminCsrf()) ?>">
    <title>Manage Users</title>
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
            <a href="manage_user.php" class="active">Manage Users</a>
            <a href="animal_records.php">Animal Records</a>
            <a href="view_reports.php">View Reports</a>
            <form method="post" action="logout.php" class="logout-form"><input type="hidden" name="csrf" value="<?= adminEscape(adminCsrf()) ?>"><button type="submit" class="secondary-btn">Logout</button></form>
        </nav>

        <main class="content-container" id="admin-content">
            <h2>Manage Public Users</h2>

            <section class="section-box">
                <h3>Add / Edit User</h3>
                <?php if ($successMsg): ?>
                    <div class="success-msg"><?= adminEscape($successMsg) ?></div>
                <?php endif; ?>

                <?php if ($formError): ?><p class="error-msg form-error"><?= adminEscape($formError) ?></p><?php endif; ?>
                <form method="POST" action="" id="record-form">
                    <input type="hidden" name="csrf" value="<?= adminEscape(adminCsrf()) ?>">
                    <input type="hidden" id="edit_id" name="edit_id" value="<?= htmlspecialchars($editId) ?>">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="fullname">Full Name:</label>
                            <div class="field-input">
                                <input type="text" id="fullname" name="fullname" value="<?= htmlspecialchars($old['fullname']) ?>">
                                <span class="error-msg"><?= $errors['fullname'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="usertype">User Type:</label>
                            <div class="field-input">
                                <select id="usertype" name="usertype">
                                    <option value="">Select User Type</option>
                                    <?php foreach (["Donor", "Adopter", "Both"] as $type): ?>
                                        <option value="<?= $type ?>" <?= $old['usertype'] === $type ? 'selected' : '' ?>><?= $type ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="error-msg"><?= $errors['usertype'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <div class="field-input">
                                <input type="text" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>">
                                <span class="error-msg"><?= $errors['email'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number:</label>
                            <div class="field-input">
                                <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($old['phone']) ?>">
                                <span class="error-msg"><?= $errors['phone'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <div class="field-input">
                                <input type="password" id="password" name="password" maxlength="72" autocomplete="new-password">
                                <span class="error-msg"><?= $errors['password'] ?></span><span class="small-note">Leave blank when editing to keep the password.</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-buttons">
                        <input type="submit" value="Save User" class="primary-btn">
                        <input type="button" id="clear-form" value="Reset" class="secondary-btn">
                    </div>
                </form>
            </section>

            <section class="section-box">
                <h3>Public User List</h3>
                <label class="list-search">Search: <input type="search" id="record-search" placeholder="Name, email, phone or type"></label>
                <noscript><p class="small-note">Enable JavaScript to load, search, edit and delete records.</p></noscript>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>User Type</th>
                                <th>Phone</th>
                                
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="user-tbody"></tbody>
                    </table>
                </div>
            </section>
        </main>
        <footer class="page-footer">Animal Shelter Management System — Admin Panel</footer>
    </div>
    <script src="Js/admin.js"></script>
</body>
</html>