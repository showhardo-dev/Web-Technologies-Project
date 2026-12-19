<?php
require_once __DIR__.'/common.php';
// AJAX endpoint returns JSON, not HTML.
header('Content-Type: application/json; charset=utf-8');
try {
    [$model,$conn]=database();
    $rows=$model->searchAnimals($conn,get('search'),get('type'));
    $model->closeConn($conn);
    echo json_encode($rows,JSON_THROW_ON_ERROR);
} catch (Throwable $ex) { http_response_code(500); echo json_encode(['error'=>'Search failed.']); }
