<?php

$errors = [];
$success = false;

// Allowed values for the dropdowns (used for validation AND for printing the options)
$areaList  = ["Rescue Operations", "Animal Care", "Event Support", "Fundraising", "Administration"];
$shiftList = ["Morning", "Afternoon", "Evening", "Flexible"];
$dayList   = ["sat" => "Sat", "sun" => "Sun", "mon" => "Mon", "tue" => "Tue",
              "wed" => "Wed", "thu" => "Thu", "fri" => "Fri"];

// Get submitted values
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"] ?? "");
    $dob = $_POST["dob"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirmpassword"] ?? "";
    $address = trim($_POST["address"] ?? "");

    $area = $_POST["area"] ?? "";
    $days = $_POST["days"] ?? [];
    $shift = $_POST["shift"] ?? "";
    $startdate = $_POST["startdate"] ?? "";
    $experience = trim($_POST["experience"] ?? "");

    $ecname = trim($_POST["ecname"] ?? "");
    $ecrelation = trim($_POST["ecrelation"] ?? "");
    $ecphone = trim($_POST["ecphone"] ?? "");

    $agree = isset($_POST["agree"]);

    // Patterns
    $namePattern = "/^[A-Za-z ]+$/";
    $phonePattern = "/^01[3-9][0-9]{8}$/";

    // Full Name
    if (empty($fullname)) {
        $errors["fullname"] = "Name cannot be empty";
    }
    else if (!preg_match($namePattern, $fullname)) {
        $errors["fullname"] = "Name should contain only letters";
    }

    // Date of Birth
    if (empty($dob)) {
        $errors["dob"] = "Date of birth cannot be empty";
    }
    else {
        $birthParts = explode("-", $dob);

        if (count($birthParts) != 3 ||
            !checkdate((int)$birthParts[1], (int)$birthParts[2], (int)$birthParts[0])) {

            $errors["dob"] = "Enter a valid date of birth";

        } else {

            $birthDate = new DateTime($dob);
            $today = new DateTime("today");

            if ($birthDate > $today) {
                $errors["dob"] = "Date of birth cannot be in the future";
            }
            else if ($birthDate->diff($today)->y < 16) {
                $errors["dob"] = "You must be at least 16 years old";
            }
        }
    }

    // Gender
    if (empty($gender)) {
        $errors["gender"] = "Please select a gender";
    }
    else if (!in_array($gender, ["male", "female", "other"])) {
        $errors["gender"] = "Invalid gender selection";
    }

    // Email
    if (empty($email)) {
        $errors["email"] = "Email cannot be empty";
    }
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address";
    }

    // Phone
    if (empty($phone)) {
        $errors["phone"] = "Phone number cannot be empty";
    }
    else if (!preg_match($phonePattern, $phone)) {
        $errors["phone"] = "Enter a valid 11 digit Bangladeshi phone number";
    }

    // Password
    if (empty($password)) {
        $errors["password"] = "Password cannot be empty";
    }
    else if (strlen($password) < 6 || !preg_match("/[0-9]/", $password)) {
        $errors["password"] = "Minimum 6 characters and at least one number required";
    }

    // Confirm Password
    if (empty($confirm)) {
        $errors["confirmpassword"] = "Please confirm your password";
    }
    else if ($confirm !== $password) {
        $errors["confirmpassword"] = "Passwords do not match";
    }

    // Address
    if (empty($address)) {
        $errors["address"] = "Address cannot be empty";
    }

    // Area of interest (must be one of the offered options)
    if (!in_array($area, $areaList)) {
        $errors["area"] = "Invalid area selection";
    }

    // Available Days
    if (!is_array($days)) {
        $days = [];
    }

    if (count($days) == 0) {
        $errors["days"] = "Please select at least one available day";
    }
    else {
        foreach ($days as $day) {
            if (!array_key_exists($day, $dayList)) {
                $errors["days"] = "Invalid day selection";
                break;
            }
        }
    }

    // Preferred time (must be one of the offered options)
    if (!in_array($shift, $shiftList)) {
        $errors["shift"] = "Invalid time selection";
    }

    // Available From Date
    if (empty($startdate)) {
        $errors["startdate"] = "Please select your available date";
    }
    else {
        $startParts = explode("-", $startdate);

        if (count($startParts) != 3 ||
            !checkdate((int)$startParts[1], (int)$startParts[2], (int)$startParts[0])) {

            $errors["startdate"] = "Enter a valid available date";

        } else if ($startdate < date("Y-m-d")) {

            $errors["startdate"] = "Available date cannot be in the past";
        }
    }

    // Emergency Contact Name
    if (empty($ecname)) {
        $errors["ecname"] = "Contact name cannot be empty";
    }
    else if (!preg_match($namePattern, $ecname)) {
        $errors["ecname"] = "Contact name should contain only letters";
    }

    // Relationship
    if (empty($ecrelation)) {
        $errors["ecrelation"] = "Relationship cannot be empty";
    }
    else if (!preg_match($namePattern, $ecrelation)) {
        $errors["ecrelation"] = "Relationship should contain only letters";
    }

    // Emergency Phone
    if (empty($ecphone)) {
        $errors["ecphone"] = "Contact phone cannot be empty";
    }
    else if (!preg_match($phonePattern, $ecphone)) {
        $errors["ecphone"] = "Enter a valid 11 digit phone number";
    }
    else if ($ecphone == $phone) {
        $errors["ecphone"] = "Must be different from your own number";
    }

    // Agreement
    if (!$agree) {
        $errors["agree"] = "You must agree to the volunteer guidelines";
    }

    // Final Result
    if (empty($errors)) {
        $success = true;
    }
}

// Display error helper
function showError(string $field, array $errors): void {
    if (isset($errors[$field])) {
        echo htmlspecialchars($errors[$field]);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Volunteer Registration</title>
    <link rel="stylesheet" href="../css/volunteer_reg.css">
</head>
<body>

<h1 align="center">Volunteer Registration</h1>
<h3 align="center">Join Our Rescue and Animal Care Team</h3>

<center>
    <a href="index.html">Go to Home</a>
</center>

<form id="regForm" method="POST" action="volunteer_registration.php" novalidate>

    <fieldset>
        <legend align="center">Personal Information</legend>

        <center>
            <table>

                <tr>
                    <td><label for="fullname">Full Name:</label></td>
                    <td>
                        <input type="text" id="fullname" name="fullname"
                        value="<?php echo htmlspecialchars($fullname ?? ''); ?>">
                        <span class="error-msg" id="fullname_error"><?php showError("fullname", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="dob">Date of Birth:</label></td>
                    <td>
                        <input type="date" id="dob" name="dob"
                        value="<?php echo htmlspecialchars($dob ?? ''); ?>">
                        <span class="error-msg" id="dob_error"><?php showError("dob", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label>Gender:</label></td>
                    <td>
                        <input type="radio" name="gender" value="male"
                        <?php if (($gender ?? '') == "male") echo "checked"; ?>> Male

                        <input type="radio" name="gender" value="female"
                        <?php if (($gender ?? '') == "female") echo "checked"; ?>> Female

                        <input type="radio" name="gender" value="other"
                        <?php if (($gender ?? '') == "other") echo "checked"; ?>> Other

                        <span class="error-msg" id="gender_error"><?php showError("gender", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="email">Email:</label></td>
                    <td>
                        <input type="email" id="email" name="email"
                        value="<?php echo htmlspecialchars($email ?? ''); ?>">
                        <span class="error-msg" id="email_error"><?php showError("email", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="phone">Phone Number:</label></td>
                    <td>
                        <input type="tel" id="phone" name="phone"
                        placeholder="017XXXXXXXX"
                        value="<?php echo htmlspecialchars($phone ?? ''); ?>">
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
                        <textarea id="address" name="address"><?php echo htmlspecialchars($address ?? ''); ?></textarea>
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
                                $sel = (($area ?? '') === $opt) ? "selected" : "";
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
                            $chk = in_array($val, $days ?? []) ? "checked" : "";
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
                                $sel = (($shift ?? '') === $opt) ? "selected" : "";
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
                        value="<?php echo htmlspecialchars($startdate ?? ''); ?>">
                        <span class="error-msg" id="startdate_error"><?php showError("startdate", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="experience">Experience / Skills:</label></td>
                    <td>
                        <textarea id="experience" name="experience" rows="4" cols="30"><?php echo htmlspecialchars($experience ?? ''); ?></textarea>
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
                        value="<?php echo htmlspecialchars($ecname ?? ''); ?>">
                        <span class="error-msg" id="ecname_error"><?php showError("ecname", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="ecrelation">Relationship:</label></td>
                    <td>
                        <input type="text" id="ecrelation" name="ecrelation"
                        value="<?php echo htmlspecialchars($ecrelation ?? ''); ?>">
                        <span class="error-msg" id="ecrelation_error"><?php showError("ecrelation", $errors); ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="ecphone">Contact Phone:</label></td>
                    <td>
                        <input type="tel" id="ecphone" name="ecphone"
                        placeholder="017XXXXXXXX"
                        value="<?php echo htmlspecialchars($ecphone ?? ''); ?>">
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

        <div id="form_message">

            <?php
            if ($success) {
                echo "<p class='success-msg'>Registration Successful! (checked by PHP on the server)</p>";
            }
            else if ($_SERVER["REQUEST_METHOD"] == "POST") {
                echo "<p class='form-error'>PHP validation (server-side): please correct the errors above and try again.</p>";
            }
            ?>

        </div>

    </center>

</form>

<script src="../js/volunteer_reg.js"></script>
</body>
</html>
