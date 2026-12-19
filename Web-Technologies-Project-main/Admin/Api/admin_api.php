<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../Model/AdminModel.php';

$model = new AdminModel();
$action = $_REQUEST['action'] ?? '';

if ($action === 'list_animals') {
    echo json_encode(['ok' => true, 'data' => $model->getAnimals()]);
    exit;
}

if ($action === 'delete_animal' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $ok = $model->deleteAnimal($id);
    echo json_encode(['ok' => $ok, 'message' => $ok ? "Animal $id deleted." : "Record not found."]);
    exit;
}

if ($action === 'list_users') {
    echo json_encode(['ok' => true, 'data' => $model->getUsers()]);
    exit;
}

if ($action === 'delete_user' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $ok = $model->deleteUser($id);
    echo json_encode(['ok' => $ok, 'message' => $ok ? "User $id deleted." : "User not found."]);
    exit;
}

if ($action === 'list_reports') {
    echo json_encode(['ok' => true, 'data' => $model->getReports(), 'summary' => $model->getSummaryCounts()]);
    exit;
}

if ($action === 'delete_report' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $ok = $model->deleteReport($id);
    echo json_encode(['ok' => $ok, 'message' => $ok ? "Report $id deleted." : "Report not found."]);
    exit;
}

echo json_encode(['ok' => false, 'error' => 'Invalid API action.']);