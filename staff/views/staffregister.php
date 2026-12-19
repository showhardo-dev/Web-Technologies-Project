<?php
require_once __DIR__ . '/../controllers/helpers.php';
require_once __DIR__ . '/../models/Validator.php';

$flash = pullFlash();
$errors = $flash['errors'];
$old = $flash['old'];

renderHeader('Animal Shelter Management System', 'Saving Animals, Supporting Life', guestNav(), 'register');
?>
        <div class="form-container">
            <h2>Staff / Shelter Manager Registration</h2>
            <p style="text-align:center;">Create your staff account to manage animal care, adoption requests and inventory.</p>

            <?php if (!empty($errors)) { ?>
            <div class="result-box error-box">Registration failed! Please correct the errors shown below.</div>
            <?php } ?>

            <form id="staffRegisterForm" action="../controllers/RegisterController.php" method="post" novalidate>

                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="full_name" value="<?php echo old($old, 'full_name'); ?>" placeholder="e.g. Rahim Uddin">
                    <div class="error" id="err-fullName"><?php echo err($errors, 'full_name'); ?></div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="text" id="email" name="email" value="<?php echo old($old, 'email'); ?>" placeholder="e.g. staff@gmail.com">
                    <div class="error" id="err-email"><?php echo err($errors, 'email'); ?></div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" value="<?php echo old($old, 'phone'); ?>" placeholder="017XXXXXXXX">
                    <div class="error" id="err-phone"><?php echo err($errors, 'phone'); ?></div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="At least 6 characters with a number">
                    <div class="error" id="err-password"><?php echo err($errors, 'password'); ?></div>
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" id="confirmPassword" name="confirm_password">
                    <div class="error" id="err-confirmPassword"><?php echo err($errors, 'confirm_password'); ?></div>
                </div>

                <div class="form-group">
                    <label><input type="checkbox" id="showPassword"> Show passwords</label>
                </div>

                <div class="form-group">
                    <label for="staffId">Staff ID</label>
                    <input type="text" id="staffId" name="staff_id" value="<?php echo old($old, 'staff_id'); ?>" placeholder="e.g. STF-1001">
                    <div class="error" id="err-staffId"><?php echo err($errors, 'staff_id'); ?></div>
                </div>

                <div class="form-group">
                    <label for="designation">Designation</label>
                    <select id="designation" name="designation">
                        <option value="">-- Select Designation --</option>
                        <?php foreach (Validator::DESIGNATIONS as $item) { ?>
                        <option value="<?php echo e($item); ?>" <?php echo isSelected($old, 'designation', $item); ?>><?php echo e($item); ?></option>
                        <?php } ?>
                    </select>
                    <div class="error" id="err-designation"><?php echo err($errors, 'designation'); ?></div>
                </div>

                <div class="form-group">
                    <label>Work Shift</label>
                    <div class="inline-options">
                        <?php foreach (Validator::SHIFTS as $item) { ?>
                        <label><input type="radio" name="shift" value="<?php echo e($item); ?>" <?php echo isChecked($old, 'shift', $item); ?>> <?php echo e($item); ?></label>
                        <?php } ?>
                    </div>
                    <div class="error" id="err-shift"><?php echo err($errors, 'shift'); ?></div>
                </div>

                <div class="form-group">
                    <label for="joiningDate">Joining Date</label>
                    <input type="date" id="joiningDate" name="joining_date" value="<?php echo old($old, 'joining_date'); ?>">
                    <div class="error" id="err-joiningDate"><?php echo err($errors, 'joining_date'); ?></div>
                </div>

                <div class="form-group">
                    <label for="experience">Years of Experience</label>
                    <input type="number" id="experience" name="experience" value="<?php echo old($old, 'experience'); ?>" placeholder="e.g. 3">
                    <div class="error" id="err-experience"><?php echo err($errors, 'experience'); ?></div>
                </div>

                <div class="form-group">
                    <label for="nid">National ID (NID) Number</label>
                    <input type="text" id="nid" name="nid" value="<?php echo old($old, 'nid'); ?>" placeholder="10, 13 or 17 digits">
                    <div class="error" id="err-nid"><?php echo err($errors, 'nid'); ?></div>
                </div>

                <div class="form-group">
                    <label for="emergencyContact">Emergency Contact Number</label>
                    <input type="text" id="emergencyContact" name="emergency_contact" value="<?php echo old($old, 'emergency_contact'); ?>" placeholder="018XXXXXXXX">
                    <div class="error" id="err-emergencyContact"><?php echo err($errors, 'emergency_contact'); ?></div>
                </div>

                <div class="form-group">
                    <label>Responsible Work Areas</label>
                    <div class="inline-options">
                        <?php foreach (Validator::WORK_AREAS as $item) { ?>
                        <label><input type="checkbox" name="workArea[]" value="<?php echo e($item); ?>" <?php echo areaChecked($old, $item); ?>> <?php echo e($item); ?></label>
                        <?php } ?>
                    </div>
                    <div class="error" id="err-workArea"><?php echo err($errors, 'workArea'); ?></div>
                </div>

                <div class="form-group">
                    <label for="address">Present Address</label>
                    <textarea id="address" name="address" rows="3" placeholder="House, road, area, city"><?php echo old($old, 'address'); ?></textarea>
                    <div class="error" id="err-address"><?php echo err($errors, 'address'); ?></div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn">Register</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                </div>

                <div id="formResult" class="result-box"></div>
            </form>

            <p class="back-link"><a href="login.php">Already have an account? Login</a></p>
        </div>
<?php
renderFooter(['../js/staff-registration-validation.js']);
