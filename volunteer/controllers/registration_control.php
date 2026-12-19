<?php
// Registration page: validates the form and creates the volunteer.
require_once __DIR__ . "/common.php";

if (volunteerId()) {
    redirect("tasks.php");
}

$errors = [];

// Allowed values for the dropdowns (used for validation AND for printing the options)
$areaList  = ["Rescue Operations", "Animal Care", "Event Support", "Fundraising", "Administration"];
$shiftList = ["Morning", "Afternoon", "Evening", "Flexible"];
$dayList   = ["sat" => "Sat", "sun" => "Sun", "mon" => "Mon", "tue" => "Tue",
              "wed" => "Wed", "thu" => "Thu", "fri" => "Fri"];

// Get submitted values (all empty when the page is first opened)
$d = [];
foreach (["fullname", "dob", "gender", "email", "phone", "address", "area", "shift",
          "startdate", "experience", "ecname", "ecrelation", "ecphone"] as $field) {
    $d[$field] = post($field);
}
$d["days"] = is_array($_POST["days"] ?? null) ? $_POST["days"] : [];
$agree = isset($_POST["agree"]);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    checkCsrf();

    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $confirm = is_string($_POST["confirmpassword"] ?? null) ? $_POST["confirmpassword"] : "";

    // Full Name
    if ($d["fullname"] === "") {
        $errors["fullname"] = "Name cannot be empty";
    }
    else if (!validName($d["fullname"])) {
        $errors["fullname"] = "Name should contain only letters (maximum 100)";
    }

    // Date of Birth
    if ($d["dob"] === "") {
        $errors["dob"] = "Date of birth cannot be empty";
    }
    else if (!validDate($d["dob"])) {
        $errors["dob"] = "Enter a valid date of birth";
    }
    else if ($d["dob"] > date("Y-m-d")) {
        $errors["dob"] = "Date of birth cannot be in the future";
    }
    else if ((new DateTime($d["dob"]))->diff(new DateTime("today"))->y < 16) {
        $errors["dob"] = "You must be at least 16 years old";
    }

    // Gender
    if ($d["gender"] === "") {
        $errors["gender"] = "Please select a gender";
    }
    else if (!in_array($d["gender"], ["male", "female", "other"], true)) {
        $errors["gender"] = "Invalid gender selection";
    }

    // Email
    if ($d["email"] === "") {
        $errors["email"] = "Email cannot be empty";
    }
    else if (strlen($d["email"]) > 100 || !filter_var($d["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address";
    }

    // Phone
    if ($d["phone"] === "") {
        $errors["phone"] = "Phone number cannot be empty";
    }
    else if (!validPhone($d["phone"])) {
        $errors["phone"] = "Enter a valid 11 digit Bangladeshi phone number";
    }

    // Password (72 characters is the limit of PHP's password hashing)
    if ($password === "") {
        $errors["password"] = "Password cannot be empty";
    }
    else if (strlen($password) < 6 || !preg_match("/[0-9]/", $password)) {
        $errors["password"] = "Minimum 6 characters and at least one number required";
    }
    else if (strlen($password) > 72 || strpos($password, "\0") !== false) {
        $errors["password"] = "Password is too long (maximum 72 characters)";
    }

    // Confirm Password
    if ($confirm === "") {
        $errors["confirmpassword"] = "Please confirm your password";
    }
    else if ($confirm !== $password) {
        $errors["confirmpassword"] = "Passwords do not match";
    }

    // Address
    if ($d["address"] === "") {
        $errors["address"] = "Address cannot be empty";
    }
    else if (mb_strlen($d["address"]) > 500) {
        $errors["address"] = "Address is too long (maximum 500 characters)";
    }

    // Area of interest (must be one of the offered options)
    if (!in_array($d["area"], $areaList, true)) {
        $errors["area"] = "Invalid area selection";
    }

    // Available Days
    if (count($d["days"]) == 0) {
        $errors["days"] = "Please select at least one available day";
    }
    else {
        $d["days"] = array_unique($d["days"], SORT_REGULAR);
        foreach ($d["days"] as $day) {
            if (!in_array($day, array_keys($dayList), true)) {
                $errors["days"] = "Invalid day selection";
                $d["days"] = [];
                break;
            }
        }
    }

    // Preferred time (must be one of the offered options)
    if (!in_array($d["shift"], $shiftList, true)) {
        $errors["shift"] = "Invalid time selection";
    }

    // Available From Date
    if ($d["startdate"] === "") {
        $errors["startdate"] = "Please select your available date";
    }
    else if (!validDate($d["startdate"])) {
        $errors["startdate"] = "Enter a valid available date";
    }
    else if ($d["startdate"] < date("Y-m-d")) {
        $errors["startdate"] = "Available date cannot be in the past";
    }

    // Experience (optional)
    if (mb_strlen($d["experience"]) > 1000) {
        $errors["experience"] = "Experience is too long (maximum 1000 characters)";
    }

    // Emergency Contact Name
    if ($d["ecname"] === "") {
        $errors["ecname"] = "Contact name cannot be empty";
    }
    else if (!validName($d["ecname"])) {
        $errors["ecname"] = "Contact name should contain only letters (maximum 100)";
    }

    // Relationship
    if ($d["ecrelation"] === "") {
        $errors["ecrelation"] = "Relationship cannot be empty";
    }
    else if (strlen($d["ecrelation"]) > 50 || !validName($d["ecrelation"])) {
        $errors["ecrelation"] = "Relationship should contain only letters (maximum 50)";
    }

    // Emergency Phone
    if ($d["ecphone"] === "") {
        $errors["ecphone"] = "Contact phone cannot be empty";
    }
    else if (!validPhone($d["ecphone"])) {
        $errors["ecphone"] = "Enter a valid 11 digit phone number";
    }
    else if ($d["ecphone"] === $d["phone"]) {
        $errors["ecphone"] = "Must be different from your own number";
    }

    // Agreement
    if (!$agree) {
        $errors["agree"] = "You must agree to the volunteer guidelines";
    }

    // Save the volunteer, then show the new Volunteer ID on the login page
    if (empty($errors)) {
        [$model, $conn] = database();
        try {
            $newId = formatVolunteerId($model->insertVolunteer($conn, $d, password_hash($password, PASSWORD_DEFAULT)));
            $model->closeConn($conn);
            $_SESSION["volunteer_new_id"] = $newId;
            setMessage("success-msg", "Registration Successful! Your Volunteer ID is $newId. Use it to log in.");
            redirect("login.php");
        } catch (mysqli_sql_exception $error) {
            // 1062 = duplicate value in a UNIQUE column (email)
            if ($error->getCode() != 1062) {
                throw $error;
            }
            $errors["email"] = "This email is already registered";
        }
    }
}
