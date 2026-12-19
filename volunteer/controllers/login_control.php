<?php
// Login page: checks the volunteer, then starts the session and sets the cookie.
require_once __DIR__ . "/common.php";

if (volunteerId()) {
    redirect("tasks.php");
}

$errors = [];
$remembered = is_string($_COOKIE["volunteer_login_id"] ?? null) ? $_COOKIE["volunteer_login_id"] : "";
$loginid = $_SESSION["volunteer_new_id"] ?? $remembered;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    checkCsrf();

    $loginid = strtoupper(post("loginid"));
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

    // Volunteer ID
    if ($loginid === "") {
        $errors["loginid"] = "Volunteer ID cannot be empty";
    }
    else if (!preg_match("/^V[0-9]{3,9}$/", $loginid)) {
        $errors["loginid"] = "Enter a valid Volunteer ID, like V001";
    }

    // Password
    if ($password === "") {
        $errors["password"] = "Password cannot be empty";
    }
    else if (strlen($password) < 6) {
        $errors["password"] = "Password must contain at least 6 characters";
    }

    if (empty($errors)) {
        [$model, $conn] = database();
        $volunteer = $model->getVolunteer($conn, (int)substr($loginid, 1));
        $model->closeConn($conn);

        if ($volunteer && password_verify($password, $volunteer["password"])) {
            // Session: remembers who is logged in.
            session_regenerate_id(true);
            $_SESSION["volunteer_id"] = $volunteer["volunteer_id"];
            $_SESSION["volunteer_name"] = $volunteer["full_name"];
            unset($_SESSION["volunteer_new_id"]);

            // Cookie: remembers only the Volunteer ID for 7 days, never the password.
            $remember = post("remember") === "1";
            setcookie("volunteer_login_id", $remember ? $loginid : "", [
                "expires" => $remember ? time() + 7 * 24 * 60 * 60 : time() - 3600,
                "path" => "/",
                "httponly" => true,
                "samesite" => "Lax"
            ]);

            redirect("tasks.php");
        }
        $errors["general"] = "Invalid Volunteer ID or password";
    }
}
