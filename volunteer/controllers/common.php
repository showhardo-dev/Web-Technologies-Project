<?php
// Shared helpers for every Volunteer controller: session, security, validation and messages.
date_default_timezone_set("Asia/Dhaka");

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . "/../models/db.php";

// Show a short message instead of technical details if the database fails.
set_exception_handler(function ($error) {
    error_log($error);
    http_response_code(500);
    exit("Something went wrong. Please check that MySQL is running and volunteer.sql is imported.");
});

/* ---------- Input and output ---------- */

// Make text safe to print inside HTML.
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function post($key)
{
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : "";
}

function get($key)
{
    return is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : "";
}

function redirect($page)
{
    header("Location: " . $page);
    exit;
}

function database()
{
    $model = new VolunteerModel();
    return [$model, $model->openConn()];
}

/* ---------- Session ---------- */

function volunteerId()
{
    return (int)($_SESSION["volunteer_id"] ?? 0);
}

// Volunteer number 1 is shown to the user as V001.
function formatVolunteerId($number)
{
    return sprintf("V%03d", $number);
}

function requireLogin()
{
    if (!volunteerId()) {
        redirect("login.php");
    }
}

// A secret token in every form proves that the form came from our own page.
function csrf()
{
    if (empty($_SESSION["volunteer_csrf"])) {
        $_SESSION["volunteer_csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["volunteer_csrf"];
}

function checkCsrf()
{
    if (!hash_equals(csrf(), post("csrf"))) {
        http_response_code(403);
        exit("Invalid form token. Please reload the page.");
    }
}

// Keep a message in the session so it can be shown once after a redirect.
function setMessage($type, $text)
{
    $_SESSION["volunteer_message"] = ["type" => $type, "text" => $text];
}

function showMessage($errors = [])
{
    if (!empty($errors)) {
        echo "<p class='form-error'>" . e($errors["general"] ?? "PHP validation (server-side): please correct the errors and try again.") . "</p>";
    }
    else if (isset($_SESSION["volunteer_message"])) {
        $message = $_SESSION["volunteer_message"];
        unset($_SESSION["volunteer_message"]);
        echo "<p class='" . e($message["type"]) . "'>" . e($message["text"]) . "</p>";
    }
}

/* ---------- Validation ---------- */

function showError($field, $errors)
{
    echo e($errors[$field] ?? "");
}

function validName($value)
{
    return strlen($value) <= 100 && preg_match("/^[A-Za-z ]+$/", $value);
}

function validPhone($value)
{
    return preg_match("/^01[3-9][0-9]{8}$/", $value);
}

// Accept only a real date written as YYYY-MM-DD.
function validDate($value)
{
    $date = DateTime::createFromFormat("!Y-m-d", $value);
    return $date && $date->format("Y-m-d") === $value && $value >= "1900-01-01";
}

// Accept only a real time written as HH:MM.
function validTime($value)
{
    return preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $value);
}
