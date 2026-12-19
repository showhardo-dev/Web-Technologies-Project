<?php
require_once __DIR__ . '/../controllers/helpers.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$flash = pullFlash();
$errors = $flash['errors'];
$old = $flash['old'];
$success = $flash['success'];

$savedEmail = isset($old['email']) ? $old['email'] : (isset($_COOKIE['staff_remember_email']) ? $_COOKIE['staff_remember_email'] : '');

renderHeader('Staff Login', 'Saving Animals, Supporting Life', guestNav(), 'login');
?>
        <div class="form-container">
            <h2>Staff Login</h2>
            <p style="text-align:center;">Login to manage animal care, adoption requests and inventory.</p>

            <?php if ($success !== '') { ?>
            <div class="result-box success-box"><?php echo e($success); ?></div>
            <?php } ?>

            <?php if (isset($errors['login'])) { ?>
            <div class="result-box error-box"><?php echo e($errors['login']); ?></div>
            <?php } ?>

            <form id="loginForm" action="../controllers/AuthController.php" method="post" novalidate>
                <input type="hidden" name="action" value="login">

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="text" id="email" name="email" value="<?php echo e($savedEmail); ?>" placeholder="e.g. staff@gmail.com">
                    <div class="error" id="err-email"><?php echo err($errors, 'email'); ?></div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password">
                    <div class="error" id="err-password"><?php echo err($errors, 'password'); ?></div>
                </div>

                <div class="form-group">
                    <label for="userType">User Category</label>
                    <select id="userType" name="user_type">
                        <option value="">-- Select Category --</option>
                        <option value="Staff" <?php echo isSelected($old, 'user_type', 'Staff'); ?>>Staff</option>
                    </select>
                    <div class="error" id="err-userType"><?php echo err($errors, 'user_type'); ?></div>
                </div>

                <div class="form-group">
                    <label><input type="checkbox" id="showPassword"> Show password</label>
                    <label><input type="checkbox" name="remember" <?php echo isset($_COOKIE['staff_remember_email']) ? 'checked' : ''; ?>> Remember me</label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn">Login</button>
                </div>

                <div id="formResult" class="result-box"></div>
            </form>

            <p class="back-link"><a href="staffregister.php">New staff member? Register here</a></p>
        </div>
<?php
renderFooter(['../js/login-validation.js']);
