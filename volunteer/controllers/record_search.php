<?php
// AJAX: searches tasks, rescues or care records and returns JSON, not HTML.
require_once __DIR__ . "/common.php";
header("Content-Type: application/json; charset=utf-8");

if (!volunteerId()) {
    http_response_code(401);
    exit(json_encode(["error" => "Please log in again"]));
}

[$model, $conn] = database();

if (get("list") === "tasks") {
    $records = $model->searchTasks($conn, volunteerId(), get("search"), get("filter"));
}
else if (get("list") === "rescues") {
    $records = $model->searchRescues($conn, volunteerId(), get("search"), get("filter"));
}
else if (get("list") === "care") {
    $records = $model->searchCare($conn, volunteerId(), get("search"), get("filter"));
}
else {
    http_response_code(400);
    $records = ["error" => "Unknown list"];
}

$model->closeConn($conn);
echo json_encode($records);
