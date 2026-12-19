<?php
require_once __DIR__ . '/../controllers/helpers.php';

requireStaff();
renderHeader('Staff Dashboard', 'Animal Shelter Management System', staffNav(), 'dashboard');
?>
        <div class="page-title">
            <h2>Welcome, <?php echo e($_SESSION['staff_name']); ?>!</h2>
            <p>Manage daily shelter activities from one place. Last login: <?php echo e($_SESSION['last_login']); ?></p>
        </div>

        <div class="card-grid" id="statsBox"></div>

        <div class="page-title" style="margin-top:2rem;">
            <h2>Quick Actions</h2>
        </div>

        <div class="card-grid">
            <div class="card">
                <span class="badge">Care</span>
                <h3>Animal Care</h3>
                <p>Maintain animal care records and status.</p>
                <a href="animal-care.php" class="btn">Open Animal Care</a>
            </div>

            <div class="card">
                <span class="badge">Animals</span>
                <h3>Animal Records</h3>
                <p>Add, edit and remove animals in the shelter.</p>
                <a href="animals.php" class="btn">Manage Animals</a>
            </div>

            <div class="card">
                <span class="badge">Adopt</span>
                <h3>Adoption Requests</h3>
                <p>Review and update adoption requests.</p>
                <a href="adoption-requests.php" class="btn">Manage Requests</a>
            </div>

            <div class="card">
                <span class="badge">Stock</span>
                <h3>Shelter Inventory</h3>
                <p>Manage food, medicine and other supplies.</p>
                <a href="inventory.php" class="btn">Manage Inventory</a>
            </div>
        </div>
<?php
renderFooter(['../js/ajax.js', '../js/dashboard.js']);
