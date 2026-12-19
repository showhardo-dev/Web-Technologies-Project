<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/AnimalModel.php';

requireStaffJson();

function readAnimal($input)
{
    $ageValue = inputValue($input, 'age_value');
    $ageUnit = inputValue($input, 'age_unit');

    $data = [
        'animal_name' => inputValue($input, 'animal_name'),
        'animal_type' => inputValue($input, 'animal_type'),
        'breed' => inputValue($input, 'breed'),
        'gender' => inputValue($input, 'gender'),
        'health' => inputValue($input, 'health'),
        'temperament' => inputValue($input, 'temperament'),
        'status' => inputValue($input, 'status'),
        'image_url' => inputValue($input, 'image_url')
    ];

    $errors = [];

    if (empty($data['animal_name'])) {
        $errors[] = 'Animal name cannot be empty';
    } elseif (!preg_match('/^[A-Za-z ]+$/', $data['animal_name'])) {
        $errors[] = 'Animal name should contain only letters';
    }

    if (!in_array($data['animal_type'], ['Dog', 'Cat', 'Bird', 'Other'])) {
        $errors[] = 'Select a valid animal type';
    }

    if (empty($data['breed'])) {
        $errors[] = 'Breed cannot be empty';
    } elseif (strlen($data['breed']) > 100) {
        $errors[] = 'Breed is too long';
    }

    if (filter_var($ageValue, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 30]]) === false) {
        $errors[] = 'Age must be a whole number between 0 and 30';
    }

    if (!in_array($ageUnit, ['Months', 'Years'])) {
        $errors[] = 'Select age unit';
    }

    if (!in_array($data['gender'], ['Male', 'Female'])) {
        $errors[] = 'Select a valid gender';
    }

    if (!in_array($data['health'], ['Healthy', 'Under Treatment', 'Injured', 'Recovering'])) {
        $errors[] = 'Select a valid health status';
    }

    if (!in_array($data['temperament'], ['Friendly', 'Calm', 'Playful', 'Gentle', 'Social', 'Quiet'])) {
        $errors[] = 'Select a valid temperament';
    }

    if (!in_array($data['status'], ['Available', 'Pending', 'Adopted'])) {
        $errors[] = 'Select a valid status';
    }

    if (empty($data['image_url'])) {
        $data['image_url'] = 'https://placehold.co/700x500?text=Animal';
    } elseif (!filter_var($data['image_url'], FILTER_VALIDATE_URL) || !str_starts_with($data['image_url'], 'http')) {
        $errors[] = 'Image URL must be a valid web address';
    }

    $unit = ($ageValue === '1' && $ageUnit === 'Years') ? 'Year' : (($ageValue === '1' && $ageUnit === 'Months') ? 'Month' : $ageUnit);
    $data['age'] = $ageValue . ' ' . $unit;

    return [$data, $errors];
}

$input = getInput();
$action = inputValue($input, 'action');
$model = new AnimalModel();

switch ($action) {
    case 'list':
        jsonResponse(['success' => true, 'data' => $model->search(inputValue($input, 'keyword'), inputValue($input, 'type'), inputValue($input, 'status'))]);

    case 'get':
        $animal = $model->find(inputValue($input, 'id'));
        if (!$animal) {
            jsonResponse(['success' => false, 'message' => 'Animal not found'], 404);
        }
        jsonResponse(['success' => true, 'data' => $animal]);

    case 'add':
        list($data, $errors) = readAnimal($input);
        if (!empty($errors)) {
            jsonResponse(['success' => false, 'message' => implode('. ', $errors)]);
        }
        $newId = $model->add($data);
        jsonResponse(['success' => true, 'message' => 'Animal added successfully with ID ' . $newId]);

    case 'update':
        list($data, $errors) = readAnimal($input);
        $id = inputValue($input, 'id');
        if (!$model->find($id)) {
            $errors[] = 'Animal not found';
        }
        if (!empty($errors)) {
            jsonResponse(['success' => false, 'message' => implode('. ', $errors)]);
        }
        $model->update($id, $data);
        jsonResponse(['success' => true, 'message' => 'Animal updated successfully']);

    case 'delete':
        $id = inputValue($input, 'id');
        if ($model->requestCount($id) > 0) {
            jsonResponse(['success' => false, 'message' => 'This animal has adoption requests, so it cannot be deleted']);
        }
        $model->delete($id);
        jsonResponse(['success' => true, 'message' => 'Animal deleted successfully']);

    default:
        jsonResponse(['success' => false, 'message' => 'Unknown action'], 400);
}
