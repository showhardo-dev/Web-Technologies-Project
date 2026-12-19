<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/CareLogModel.php';
require_once __DIR__ . '/../models/AnimalModel.php';

requireStaffJson();

function readLog($input, $animalModel)
{
    $data = [
        'animal_id' => inputValue($input, 'animal_id'),
        'care_status' => inputValue($input, 'care_status'),
        'care_notes' => inputValue($input, 'care_notes'),
        'care_date' => inputValue($input, 'care_date')
    ];

    $errors = [];

    if (empty($data['animal_id']) || !$animalModel->find($data['animal_id'])) {
        $errors[] = 'Select a valid animal';
    }

    if (!in_array($data['care_status'], ['Needs Care', 'Under Care', 'Stable'])) {
        $errors[] = 'Select a valid care status';
    }

    if (strlen($data['care_notes']) < 5 || strlen($data['care_notes']) > 255) {
        $errors[] = 'Care notes must be between 5 and 255 characters';
    }

    $parts = explode('-', $data['care_date']);

    if (count($parts) !== 3 || !checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
        $errors[] = 'Enter a valid care date';
    } elseif (strtotime($data['care_date']) > strtotime('today')) {
        $errors[] = 'Care date cannot be in the future';
    }

    return [$data, $errors];
}

$input = getInput();
$action = inputValue($input, 'action');
$model = new CareLogModel();
$animalModel = new AnimalModel();

switch ($action) {
    case 'options':
        jsonResponse(['success' => true, 'data' => $animalModel->options()]);

    case 'list':
        jsonResponse(['success' => true, 'data' => $model->search(inputValue($input, 'animal_id'), inputValue($input, 'care_status'))]);

    case 'get':
        $log = $model->find((int)inputValue($input, 'id'));
        if (!$log) {
            jsonResponse(['success' => false, 'message' => 'Care record not found'], 404);
        }
        jsonResponse(['success' => true, 'data' => $log]);

    case 'add':
        list($data, $errors) = readLog($input, $animalModel);
        if (!empty($errors)) {
            jsonResponse(['success' => false, 'message' => implode('. ', $errors)]);
        }
        $model->add($data, $_SESSION['staff_id']);
        jsonResponse(['success' => true, 'message' => 'Care record added successfully']);

    case 'update':
        list($data, $errors) = readLog($input, $animalModel);
        $id = (int)inputValue($input, 'id');
        if (!$model->find($id)) {
            $errors[] = 'Care record not found';
        }
        if (!empty($errors)) {
            jsonResponse(['success' => false, 'message' => implode('. ', $errors)]);
        }
        $model->update($id, $data);
        jsonResponse(['success' => true, 'message' => 'Care record updated successfully']);

    case 'delete':
        $model->delete((int)inputValue($input, 'id'));
        jsonResponse(['success' => true, 'message' => 'Care record deleted successfully']);

    default:
        jsonResponse(['success' => false, 'message' => 'Unknown action'], 400);
}
