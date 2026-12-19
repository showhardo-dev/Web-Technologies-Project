<?php
// Animal care page: validation and Create, Read, Update, Delete.
require_once __DIR__ . "/common.php";
requireLogin();

$errors = [];
$healthList = ["Healthy", "Sick", "Injured", "Under Treatment"];
$behaviorList = ["Friendly", "Calm", "Playful", "Fearful", "Aggressive"];
$care = ["animal_id" => "", "care_date" => "", "food_provided" => "", "health_condition" => "Healthy",
         "care_notes" => "", "behavior" => "Friendly", "behavior_details" => ""];
$animal = null;

[$model, $conn] = database();

// The care record being edited (0 = adding a new one)
$editId = (int)($_SERVER["REQUEST_METHOD"] == "POST" ? post("record_id") : get("edit"));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    checkCsrf();

    // Delete
    if (post("operation") === "delete") {
        if ($model->deleteCare($conn, volunteerId(), $editId) > 0) {
            setMessage("success-msg", "Care record deleted");
        }
        else {
            setMessage("form-error", "Care record not found");
        }
        redirect("animal_care.php#form_message");
    }
}

// A volunteer can edit only their own care record
$saved = $editId ? $model->getCare($conn, volunteerId(), $editId) : null;
if ($editId && !$saved) {
    setMessage("form-error", "Care record not found");
    redirect("animal_care.php#form_message");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($care as $field => $value) {
        $care[$field] = post($field);
    }

    // Animal ID must exist in the shared public_animals table
    if ($care["animal_id"] === "") {
        $errors["animal_id"] = "Animal ID cannot be empty";
    }
    else {
        $animal = $model->getAnimal($conn, $care["animal_id"]);
        if ($animal) {
            $care["animal_id"] = $animal["animal_id"];
        }
        else {
            $errors["animal_id"] = "Animal not found";
        }
    }

    // Care Date
    if ($care["care_date"] === "") {
        $errors["care_date"] = "Care date cannot be empty";
    }
    else if (!validDate($care["care_date"])) {
        $errors["care_date"] = "Enter a valid date";
    }
    else if ($care["care_date"] > date("Y-m-d")) {
        $errors["care_date"] = "Care date cannot be in the future";
    }

    // Food Provided
    if ($care["food_provided"] === "") {
        $errors["food_provided"] = "Food provided cannot be empty";
    }
    else if (mb_strlen($care["food_provided"]) > 100) {
        $errors["food_provided"] = "Food provided is too long (maximum 100 characters)";
    }

    // Health Condition
    if (!in_array($care["health_condition"], $healthList, true)) {
        $errors["health_condition"] = "Invalid health condition";
    }

    // Care Notes
    if ($care["care_notes"] === "") {
        $errors["care_notes"] = "Care notes cannot be empty";
    }
    else if (mb_strlen($care["care_notes"]) > 1000) {
        $errors["care_notes"] = "Care notes are too long (maximum 1000 characters)";
    }

    // Animal Behavior
    if (!in_array($care["behavior"], $behaviorList, true)) {
        $errors["behavior"] = "Invalid behavior selection";
    }

    // Behavior Details (optional)
    if (mb_strlen($care["behavior_details"]) > 1000) {
        $errors["behavior_details"] = "Behavior details are too long (maximum 1000 characters)";
    }

    // Create or Update
    if (empty($errors)) {
        if ($editId) {
            $model->updateCare($conn, volunteerId(), $editId, $care);
            setMessage("success-msg", "Care record updated");
        }
        else {
            $model->insertCare($conn, volunteerId(), $care);
            setMessage("success-msg", "Care record saved");
        }
        redirect("animal_care.php#form_message");
    }
}
else if ($saved) {
    $care = $saved;
    $animal = $saved;
}

// Read (display/search)
$records = $model->searchCare($conn, volunteerId(), get("search"), get("filter"));
$model->closeConn($conn);
