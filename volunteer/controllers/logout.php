<?php
// Ends the volunteer's session.
require_once __DIR__ . "/common.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    redirect("../views/home.php");
}
checkCsrf();

// Remove only the Volunteer values. Other portals keep their own sessions.
foreach (array_keys($_SESSION) as $key) {
    if (strpos($key, "volunteer_") === 0) {
        unset($_SESSION[$key]);
    }
}
session_regenerate_id(true);
redirect("../views/login.php");
