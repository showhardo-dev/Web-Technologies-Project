<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/InventoryModel.php';

requireStaffJson();

function readItem($input)
{
    $data = [
        'item_name' => inputValue($input, 'item_name'),
        'category' => inputValue($input, 'category'),
        'quantity' => inputValue($input, 'quantity'),
        'storage_location' => inputValue($input, 'storage_location'),
        'notes' => inputValue($input, 'notes')
    ];

    $errors = [];

    if (empty($data['item_name'])) {
        $errors[] = 'Item name cannot be empty';
    } elseif (strlen($data['item_name']) > 100) {
        $errors[] = 'Item name is too long';
    }

    if (!in_array($data['category'], ['Animal Food', 'Medicine', 'Cleaning Supplies', 'Bedding', 'Other'])) {
        $errors[] = 'Select a valid category';
    }

    if (filter_var($data['quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        $errors[] = 'Quantity must be a whole number zero or more';
    }

    if (empty($data['storage_location'])) {
        $errors[] = 'Storage location cannot be empty';
    } elseif (strlen($data['storage_location']) > 100) {
        $errors[] = 'Storage location is too long';
    }

    if (strlen($data['notes']) > 255) {
        $errors[] = 'Notes cannot be longer than 255 characters';
    }

    return [$data, $errors];
}

$input = getInput();
$action = inputValue($input, 'action');
$model = new InventoryModel();

switch ($action) {
    case 'list':
        jsonResponse(['success' => true, 'data' => $model->search(inputValue($input, 'keyword'), inputValue($input, 'category'))]);

    case 'get':
        $item = $model->find((int)inputValue($input, 'id'));
        if (!$item) {
            jsonResponse(['success' => false, 'message' => 'Item not found'], 404);
        }
        jsonResponse(['success' => true, 'data' => $item]);

    case 'add':
        list($data, $errors) = readItem($input);
        if (!empty($errors)) {
            jsonResponse(['success' => false, 'message' => implode('. ', $errors)]);
        }
        $model->add($data);
        jsonResponse(['success' => true, 'message' => 'Item added successfully']);

    case 'update':
        list($data, $errors) = readItem($input);
        $id = (int)inputValue($input, 'id');
        if (!$model->find($id)) {
            $errors[] = 'Item not found';
        }
        if (!empty($errors)) {
            jsonResponse(['success' => false, 'message' => implode('. ', $errors)]);
        }
        $model->update($id, $data);
        jsonResponse(['success' => true, 'message' => 'Item updated successfully']);

    case 'delete':
        $model->delete((int)inputValue($input, 'id'));
        jsonResponse(['success' => true, 'message' => 'Item deleted successfully']);

    default:
        jsonResponse(['success' => false, 'message' => 'Unknown action'], 400);
}
