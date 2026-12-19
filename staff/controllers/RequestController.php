<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/RequestModel.php';
require_once __DIR__ . '/../models/AnimalModel.php';

requireStaffJson();

$input = getInput();
$action = inputValue($input, 'action');
$model = new RequestModel();
$animalModel = new AnimalModel();

switch ($action) {
    case 'list':
        jsonResponse(['success' => true, 'data' => $model->search(inputValue($input, 'keyword'), inputValue($input, 'status'))]);

    case 'set_status':
        $id = (int)inputValue($input, 'id');
        $status = inputValue($input, 'status');
        $request = $model->find($id);

        if (!$request) {
            jsonResponse(['success' => false, 'message' => 'Request not found']);
        }

        if (!in_array($status, ['Pending', 'Approved', 'Rejected'])) {
            jsonResponse(['success' => false, 'message' => 'Select a valid status']);
        }

        $model->setStatus($id, $status);

        if ($status === 'Approved') {
            $animalModel->setStatus($request['animal_id'], 'Adopted');
            $model->rejectOthers($request['animal_id'], $id);
        } elseif ($request['status'] === 'Approved') {
            $animalModel->setStatus($request['animal_id'], 'Available');
        }

        jsonResponse(['success' => true, 'message' => 'Request status changed to ' . $status]);

    case 'delete':
        $id = (int)inputValue($input, 'id');
        $request = $model->find($id);

        if (!$request) {
            jsonResponse(['success' => false, 'message' => 'Request not found']);
        }

        if ($request['status'] === 'Approved') {
            jsonResponse(['success' => false, 'message' => 'An approved request cannot be deleted']);
        }

        $model->delete($id);
        jsonResponse(['success' => true, 'message' => 'Request deleted successfully']);

    default:
        jsonResponse(['success' => false, 'message' => 'Unknown action'], 400);
}
