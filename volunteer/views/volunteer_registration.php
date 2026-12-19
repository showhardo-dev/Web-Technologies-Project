<?php require_once __DIR__ . "/../controllers/registration_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Volunteer Registration</title>
    <link rel="stylesheet" href="../css/volunteer_reg.css">
    <link rel="stylesheet" href="../css/common.css">
</head>
<body>

<h1 align="center">Volunteer Registration</h1>
<h3 align="center">Join Our Rescue and Animal Care Team</h3>

<?php require __DIR__ . "/navbar.php"; ?>

<form id="regForm" method="POST" action="volunteer_registration.php" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">

    <fieldset>
        <legend align="center">Personal Information</legend>

        <center>
            <table>

                <tr>
                    <td><label for="fullname">Full Name:</label></td>
                    <td>
                        <input type="text" id="fullname" name="fullname"
                        value="<?= e($d["fullname"]) ?>">
                        <span class="error-msg" id="fullname_error"><?php showError("fullname", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="dob">Date of Birth:</label></td>
                    <td>
                        <input type="date" id="dob" name="dob"
                        value="<?= e($d["dob"]) ?>">
                        <span class="error-msg" id="dob_error"><?php showError("dob", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label>Gender:</label></td>
                    <td>
                        <input type="radio" name="gender" value="male"
                        <?php if ($d["gender"] == "male") echo "checked"; ?>> Male

                        <input type="radio" name="gender" value="female"
                        <?php if ($d["gender"] == "female") echo "checked"; ?>> Female

                        <input type="radio" name="gender" value="other"
                        <?php if ($d["gender"] == "other") echo "checked"; ?>> Other

                        <span class="error-msg" id="gender_error"><?php showError("gender", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="email">Email:</label></td>
                    <td>
                        <input type="email" id="email" name="email"
                        value="<?= e($d["email"]) ?>">
                        <span class="error-msg" id="email_error"><?php showError("email", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="phone">Phone Number:</label></td>
                    <td>
                        <input type="tel" id="phone" name="phone"
                        placeholder="017XXXXXXXX"
                        value="<?= e($d["phone"]) ?>">
                        <span class="error-msg" id="phone_error"><?php showError("phone", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="password">Password:</label></td>
                    <td>
                        <input type="password" id="password" name="password">
                        <span class="error-msg" id="password_error"><?php showError("password", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="confirmpassword">Confirm Password:</label></td>
                    <td>
                        <input type="password" id="confirmpassword" name="confirmpassword">
                        <span class="error-msg" id="confirmpassword_error"><?php showError("confirmpassword", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="address">Address:</label></td>
                    <td>
                        <textarea id="address" name="address"><?= e($d["address"]) ?></textarea>
                        <span class="error-msg" id="address_error"><?php showError("address", $errors); ?></span>
                    </td>
                </tr>

            </table>
        </center>
    </fieldset>

    <br>

    <fieldset>
        <legend align="center">Volunteer Preferences</legend>

        <center>
            <table>

                <tr>
                    <td><label for="area">Area of Interest:</label></td>
                    <td>
                        <select id="area" name="area">
                            <?php
                            foreach ($areaList as $opt) {
                                $sel = ($d["area"] === $opt) ? "selected" : "";
                                echo "<option $sel>" . htmlspecialchars($opt) . "</option>";
                            }
                            ?>
                        </select>
                        <span class="error-msg" id="area_error"><?php showError("area", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label>Days Available:</label></td>
                    <td>
                        <?php
                        foreach ($dayList as $val => $label) {
                            $chk = in_array($val, $d["days"]) ? "checked" : "";
                            echo "<input type='checkbox' name='days[]' value='$val' $chk> $label ";
                        }
                        ?>

                        <span class="error-msg" id="days_error"><?php showError("days", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="shift">Preferred Time:</label></td>
                    <td>
                        <select id="shift" name="shift">
                            <?php
                            foreach ($shiftList as $opt) {
                                $sel = ($d["shift"] === $opt) ? "selected" : "";
                                echo "<option $sel>" . htmlspecialchars($opt) . "</option>";
                            }
                            ?>
                        </select>
                        <span class="error-msg" id="shift_error"><?php showError("shift", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="startdate">Available From:</label></td>
                    <td>
                        <input type="date" id="startdate" name="startdate"
                        value="<?= e($d["startdate"]) ?>">
                        <span class="error-msg" id="startdate_error"><?php showError("startdate", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="experience">Experience / Skills:</label></td>
                    <td>
                        <textarea id="experience" name="experience" rows="4" cols="30"><?= e($d["experience"]) ?></textarea>
                        <span class="error-msg" id="experience_error"><?php showError("experience", $errors); ?></span>
                    </td>
                </tr>

            </table>
        </center>
    </fieldset>

    <br>

    <fieldset>
        <legend align="center">Emergency Contact</legend>

        <center>
            <table>

                <tr>
                    <td><label for="ecname">Contact Name:</label></td>
                    <td>
                        <input type="text" id="ecname" name="ecname"
                        value="<?= e($d["ecname"]) ?>">
                        <span class="error-msg" id="ecname_error"><?php showError("ecname", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="ecrelation">Relationship:</label></td>
                    <td>
                        <input type="text" id="ecrelation" name="ecrelation"
                        value="<?= e($d["ecrelation"]) ?>">
                        <span class="error-msg" id="ecrelation_error"><?php showError("ecrelation", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="ecphone">Contact Phone:</label></td>
                    <td>
                        <input type="tel" id="ecphone" name="ecphone"
                        placeholder="017XXXXXXXX"
                        value="<?= e($d["ecphone"]) ?>">
                        <span class="error-msg" id="ecphone_error"><?php showError("ecphone", $errors); ?></span>
                    </td>
                </tr>

            </table>
        </center>
    </fieldset>

    <br>

    <center>

        <input type="checkbox" id="agree" name="agree" value="yes"
        <?php if (!empty($agree)) echo "checked"; ?>>

        <label for="agree">I agree to follow the volunteer guidelines.</label>

        <br>

        <span class="error-msg" id="agree_error"><?php showError("agree", $errors); ?></span>

        <br><br>

        <button type="submit">Register</button>
        <button type="reset" id="clearBtn">Clear</button>

        <div id="form_message"><?php showMessage($errors); ?></div>

    </center>

</form>

<script src="../js/volunteer_reg.js"></script>
</body>
</html>
