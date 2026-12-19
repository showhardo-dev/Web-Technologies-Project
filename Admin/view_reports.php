<?php
require_once __DIR__ . "/Controller/AdminController.php";
$controller = new AdminController();
extract($controller->handleViewReports());
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?= adminEscape(adminCsrf()) ?>">
    <title>View Reports</title>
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
            <a href="animal_records.php">Animal Records</a>
            <a href="view_reports.php" class="active">View Reports</a>
            <form method="post" action="logout.php" class="logout-form"><input type="hidden" name="csrf" value="<?= adminEscape(adminCsrf()) ?>"><button type="submit" class="secondary-btn">Logout</button></form>
        </nav>

        <main class="content-container" id="admin-content">
            <h2>View Reports</h2>

            <section class="section-box">
                <h3>Report Filters</h3>
                <?php if ($successMsg): ?>
                    <div class="success-msg"><?= adminEscape($successMsg) ?></div>
                <?php endif; ?>

                <?php if ($formError): ?><p class="error-msg form-error"><?= adminEscape($formError) ?></p><?php endif; ?>
                <form method="POST" action="" id="record-form">
                    <input type="hidden" name="csrf" value="<?= adminEscape(adminCsrf()) ?>">
                    <div class="report-filters">
                        <div class="form-group">
                            <label for="report-type">Report Type:</label>
                            <select id="report-type" name="report_type">
                                <?php foreach (["Animal Report", "User Report", "Adoption Report", "Health Report", "Donation Report"] as $rt): ?>
                                    <option value="<?= $rt ?>" <?= $old['report_type'] === $rt ? 'selected' : '' ?>><?= $rt ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="error-msg"><?= $errors['report_type'] ?></span>
                        </div>
                        <div class="form-group">
                            <label for="start-date">From Date:</label>
                            <input type="date" id="start-date" name="start_date" value="<?= htmlspecialchars($old['start_date']) ?>">
                            <span class="error-msg"><?= $errors['start_date'] ?></span>
                        </div>
                        <div class="form-group">
                            <label for="end-date">To Date:</label>
                            <input type="date" id="end-date" name="end_date" value="<?= htmlspecialchars($old['end_date']) ?>">
                            <span class="error-msg"><?= $errors['end_date'] ?></span>
                        </div>
                        <div class="form-group">
                            <label for="report-status">Status:</label>
                            <select id="report-status" name="status">
                                <?php foreach ($statuses as $st): ?>
                                    <option value="<?= $st ?>" <?= $old['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="error-msg"><?= $errors['status'] ?></span>
                        </div>
                    </div>
                    <div class="form-buttons">
                        <input type="submit" value="Generate Report" class="primary-btn">
                        <input type="button" id="clear-form" value="Clear" class="secondary-btn">
                    </div>
                </form>
            </section>

            <section class="summary-grid">
                <div class="summary-card blue-card"><span>Total Animals</span><strong><?= $summary['total'] ?></strong></div>
                <div class="summary-card green-card"><span>Adopted</span><strong><?= $summary['adopted'] ?></strong></div>
                <div class="summary-card orange-card"><span>Under Treatment</span><strong><?= $summary['treatment'] ?></strong></div>
                <div class="summary-card red-card"><span>Available</span><strong><?= $summary['available'] ?></strong></div>
            </section>

            <section class="section-box">
                <h3>Report Results</h3>
                <p class="small-note">Results use current database records. History is kept until you log out. Date filters apply to adoption and donation reports only.</p>
                <noscript><p class="small-note">Enable JavaScript to load, search, edit and delete records.</p></noscript>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr><th>Report ID</th><th>Report Type</th><th>Filter</th><th>Total Count</th><th>Generated On</th><th>Actions</th></tr>
                        </thead>
                        <tbody id="report-tbody"></tbody>
                    </table>
                </div>
            </section>
        </main>
        <footer class="page-footer">Animal Shelter Management System — Admin Panel</footer>
    </div>
    <script src="Js/admin.js"></script>
</body>
</html>