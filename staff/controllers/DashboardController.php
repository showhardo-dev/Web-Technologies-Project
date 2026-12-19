<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/AnimalModel.php';
require_once __DIR__ . '/../models/RequestModel.php';
require_once __DIR__ . '/../models/InventoryModel.php';
require_once __DIR__ . '/../models/CareLogModel.php';

requireStaffJson();

$animals = new AnimalModel();
$requests = new RequestModel();
$inventory = new InventoryModel();
$careLogs = new CareLogModel();

jsonResponse([
    'success' => true,
    'data' => [
        'animals' => $animals->count(),
        'available' => $animals->count('Available'),
        'pending_requests' => $requests->count('Pending'),
        'items' => $inventory->count(),
        'low_stock' => $inventory->count(true),
        'care_records' => $careLogs->count()
    ]
]);
