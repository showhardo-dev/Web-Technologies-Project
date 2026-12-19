<?php
// Tasks page: validation and Create, Read, Update, Delete.
require_once __DIR__ . "/common.php";
requireLogin();

$errors = [];
$statusList = ["Pending", "In Progress", "Completed"];
$task = ["task_name" => "", "task_date" => "", "task_time" => "", "task_status" => "Pending"];

[$model, $conn] = database();

// The task being edited (0 = adding a new one)
$editId = (int)($_SERVER["REQUEST_METHOD"] == "POST" ? post("record_id") : get("edit"));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    checkCsrf();

    // Delete
    if (post("operation") === "delete") {
        if ($model->deleteTask($conn, volunteerId(), $editId) > 0) {
            setMessage("success-msg", "Task deleted");
        }
        else {
            setMessage("form-error", "Task not found");
        }
        redirect("tasks.php#form_message");
    }
}

// A volunteer can edit only their own task
$saved = $editId ? $model->getTask($conn, volunteerId(), $editId) : null;
if ($editId && !$saved) {
    setMessage("form-error", "Task not found");
    redirect("tasks.php#form_message");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($task as $field => $value) {
        $task[$field] = post($field);
    }

    // Task Name
    if ($task["task_name"] === "") {
        $errors["task_name"] = "Task name cannot be empty";
    }
    else if (mb_strlen($task["task_name"]) > 100) {
        $errors["task_name"] = "Task name is too long (maximum 100 characters)";
    }

    // Task Date (an old task can still be edited if its date is not changed)
    if ($task["task_date"] === "") {
        $errors["task_date"] = "Task date cannot be empty";
    }
    else if (!validDate($task["task_date"])) {
        $errors["task_date"] = "Enter a valid date";
    }
    else if ($task["task_date"] < date("Y-m-d") && $task["task_date"] !== ($saved["task_date"] ?? "")) {
        $errors["task_date"] = "Task date cannot be in the past";
    }

    // Task Time
    if ($task["task_time"] === "") {
        $errors["task_time"] = "Task time cannot be empty";
    }
    else if (!validTime($task["task_time"])) {
        $errors["task_time"] = "Enter a valid time";
    }

    // Task Status
    if (!in_array($task["task_status"], $statusList, true)) {
        $errors["task_status"] = "Invalid status selection";
    }

    // Create or Update
    if (empty($errors)) {
        if ($editId) {
            $model->updateTask($conn, volunteerId(), $editId, $task);
            setMessage("success-msg", "Task updated");
        }
        else {
            $model->insertTask($conn, volunteerId(), $task);
            setMessage("success-msg", "Task saved");
        }
        redirect("tasks.php#form_message");
    }
}
else if ($saved) {
    $task = $saved;
}

// Read (display/search)
$records = $model->searchTasks($conn, volunteerId(), get("search"), get("filter"));
$model->closeConn($conn);
