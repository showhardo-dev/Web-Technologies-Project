<?php
require_once __DIR__ . "/Controller/AdminController.php";
$controller = new AdminController();
extract($controller->handleManageUser());
?>
<!DOCTYPE html>
<html>
<head>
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
        </nav>

        <main class="content-container" id="admin-content">
            <h2>Manage Users</h2>

            <section class="section-box">
                <h3>Add / Edit User</h3>
                <?php if ($successMsg): ?>
                    <div class="success-msg"><?= $successMsg ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="hidden" id="edit_id" name="edit_id" value="<?= htmlspecialchars($editId) ?>">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="fullname">Full Name:</label>
                            <div style="width:100%;">
                                <input type="text" id="fullname" name="fullname" value="<?= htmlspecialchars($old['fullname']) ?>">
                                <span class="error-msg"><?= $errors['fullname'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="usertype">User Type:</label>
                            <div style="width:100%;">
                                <select id="usertype" name="usertype">
                                    <option value="">Select User Type</option>
                                    <?php foreach (["Admin", "Staff", "Volunteer", "Public User"] as $type): ?>
                                        <option value="<?= $type ?>" <?= $old['usertype'] === $type ? 'selected' : '' ?>><?= $type ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="error-msg"><?= $errors['usertype'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <div style="width:100%;">
                                <input type="text" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>">
                                <span class="error-msg"><?= $errors['email'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number:</label>
                            <div style="width:100%;">
                                <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($old['phone']) ?>">
                                <span class="error-msg"><?= $errors['phone'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <div style="width:100%;">
                                <input type="password" id="password" name="password">
                                <span class="error-msg"><?= $errors['password'] ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="status">Status:</label>
                            <div style="width:100%;">
                                <select id="status" name="status">
                                    <option value="Active" <?= $old['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
                                    <option value="Inactive" <?= $old['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                                <span class="error-msg"><?= $errors['status'] ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="form-buttons">
                        <input type="submit" value="Save User" class="primary-btn">
                        <input type="reset" value="Reset" class="secondary-btn">
                    </div>
                </form>
            </section>

            <section class="section-box">
                <h3>User List</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>User Type</th>
                                <th>Phone</th>
                                <th>Status</th>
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
    <script src="js/admin.js"></script>
</body>
</html>