<?php
// Rescue page: validation and Create, Read, Update, Delete.
require_once __DIR__ . "/common.php";
requireLogin();

$errors = [];
$statusList = ["Pending", "In Progress", "Completed"];
$rescue = ["reporter_name" => "", "reporter_id" => "", "reporter_phone" => "", "rescue_type" => "",
           "location" => "", "rescue_date" => "", "rescue_time" => "", "rescue_status" => "Pending"];

[$model, $conn] = database();

// The rescue being edited (0 = adding a new one)
$editId = (int)($_SERVER["REQUEST_METHOD"] == "POST" ? post("record_id") : get("edit"));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    checkCsrf();

    // Delete
    if (post("operation") === "delete") {
        if ($model->deleteRescue($conn, volunteerId(), $editId) > 0) {
            setMessage("success-msg", "Rescue deleted");
        }
        else {
            setMessage("form-error", "Rescue not found");
        }
        redirect("rescue.php#form_message");
    }
}

// A volunteer can edit only their own rescue
$saved = $editId ? $model->getRescue($conn, volunteerId(), $editId) : null;
if ($editId && !$saved) {
    setMessage("form-error", "Rescue not found");
    redirect("rescue.php#form_message");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($rescue as $field => $value) {
        $rescue[$field] = post($field);
    }

    // Reporter Name
    if ($rescue["reporter_name"] === "") {
        $errors["reporter_name"] = "Reporter name cannot be empty";
    }
    else if (!validName($rescue["reporter_name"])) {
        $errors["reporter_name"] = "Name should contain only letters (maximum 100)";
    }

    // Reporter ID (optional, because the reporter may not be a registered user)
    if (!preg_match("/^[A-Za-z0-9-]{0,20}$/", $rescue["reporter_id"])) {
        $errors["reporter_id"] = "Use only letters, numbers and - (maximum 20)";
    }

    // Contact Number
    if ($rescue["reporter_phone"] === "") {
        $errors["reporter_phone"] = "Contact number cannot be empty";
    }
    else if (!validPhone($rescue["reporter_phone"])) {
        $errors["reporter_phone"] = "Enter a valid 11 digit Bangladeshi phone number";
    }

    // Rescue Type
    if ($rescue["rescue_type"] === "") {
        $errors["rescue_type"] = "Rescue type cannot be empty";
    }
    else if (mb_strlen($rescue["rescue_type"]) > 100) {
        $errors["rescue_type"] = "Rescue type is too long (maximum 100 characters)";
    }

    // Location
    if ($rescue["location"] === "") {
        $errors["location"] = "Location cannot be empty";
    }
    else if (mb_strlen($rescue["location"]) > 200) {
        $errors["location"] = "Location is too long (maximum 200 characters)";
    }

    // Rescue Date
    if ($rescue["rescue_date"] === "") {
        $errors["rescue_date"] = "Rescue date cannot be empty";
    }
    else if (!validDate($rescue["rescue_date"])) {
        $errors["rescue_date"] = "Enter a valid date";
    }

    // Rescue Time
    if ($rescue["rescue_time"] === "") {
        $errors["rescue_time"] = "Rescue time cannot be empty";
    }
    else if (!validTime($rescue["rescue_time"])) {
        $errors["rescue_time"] = "Enter a valid time";
    }

    // Rescue Status
    if (!in_array($rescue["rescue_status"], $statusList, true)) {
        $errors["rescue_status"] = "Invalid status selection";
    }

    // Create or Update
    if (empty($errors)) {
        if ($editId) {
            $model->updateRescue($conn, volunteerId(), $editId, $rescue);
            setMessage("success-msg", "Rescue updated");
        }
        else {
            $model->insertRescue($conn, volunteerId(), $rescue);
            setMessage("success-msg", "Rescue saved");
        }
        redirect("rescue.php#form_message");
    }
}
else if ($saved) {
    $rescue = $saved;
}

// Read (display/search)
$records = $model->searchRescues($conn, volunteerId(), get("search"), get("filter"));
$model->closeConn($conn);
