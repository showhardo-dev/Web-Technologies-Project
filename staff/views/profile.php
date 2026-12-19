<?php
require_once __DIR__ . '/../controllers/helpers.php';
require_once __DIR__ . '/../models/Validator.php';

requireStaff();
renderHeader('My Profile', 'Animal Shelter Management System', staffNav(), 'profile');
?>
        <div id="message" class="result-box"></div>

        <div class="panel">
            <h2>Profile Details</h2>
            <p class="inline-note" id="profileInfo"></p>

            <form id="profileForm" novalidate>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName">
                        <div class="error" id="err-fullName"></div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone">
                        <div class="error" id="err-phone"></div>
                    </div>

                    <div class="form-group">
                        <label for="designation">Designation</label>
                        <select id="designation">
                            <?php foreach (Validator::DESIGNATIONS as $item) { ?>
                            <option value="<?php echo e($item); ?>"><?php echo e($item); ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="shift">Work Shift</label>
                        <select id="shift">
                            <?php foreach (Validator::SHIFTS as $item) { ?>
                            <option value="<?php echo e($item); ?>"><?php echo e($item); ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="experience">Years of Experience</label>
                        <input type="text" id="experience">
                        <div class="error" id="err-experience"></div>
                    </div>

                    <div class="form-group">
                        <label for="emergencyContact">Emergency Contact Number</label>
                        <input type="text" id="emergencyContact">
                        <div class="error" id="err-emergencyContact"></div>
                    </div>

                    <div class="form-group full-width">
                        <label>Responsible Work Areas</label>
                        <div class="inline-options">
                            <?php foreach (Validator::WORK_AREAS as $item) { ?>
                            <label><input type="checkbox" name="workArea" value="<?php echo e($item); ?>"> <?php echo e($item); ?></label>
                            <?php } ?>
                        </div>
                        <div class="error" id="err-workArea"></div>
                    </div>

                    <div class="form-group full-width">
                        <label for="address">Present Address</label>
                        <textarea id="address" rows="3"></textarea>
                        <div class="error" id="err-address"></div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn">Update Profile</button>
                </div>
            </form>
        </div>

        <div class="panel">
            <h2>Change Password</h2>

            <form id="passwordForm" novalidate>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="currentPassword">Current Password</label>
                        <input type="password" id="currentPassword">
                        <div class="error" id="err-currentPassword"></div>
                    </div>

                    <div class="form-group">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword" placeholder="At least 6 characters with a number">
                        <div class="error" id="err-newPassword"></div>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Confirm New Password</label>
                        <input type="password" id="confirmPassword">
                        <div class="error" id="err-confirmPassword"></div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn">Change Password</button>
                </div>
            </form>
        </div>
<?php
renderFooter(['../js/ajax.js', '../js/profile.js']);
