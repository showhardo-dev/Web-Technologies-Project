<?php
// AJAX: finds one animal in the shared table and returns its name and type as JSON.
require_once __DIR__ . "/common.php";
header("Content-Type: application/json; charset=utf-8");

if (!volunteerId()) {
    http_response_code(401);
    exit(json_encode(["error" => "Please log in again"]));
}

[$model, $conn] = database();
$animal = $model->getAnimal($conn, get("animal_id"));
$model->closeConn($conn);

if (!$animal) {
    http_response_code(404);
    $animal = ["error" => "Animal not found"];
}
echo json_encode($animal);
