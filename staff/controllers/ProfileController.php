<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/Validator.php';
require_once __DIR__ . '/../models/StaffModel.php';

requireStaffJson();

$input = getInput();
$action = inputValue($input, 'action');
$model = new StaffModel();
$staffId = (int)$_SESSION['staff_id'];

switch ($action) {
    case 'get':
        jsonResponse(['success' => true, 'data' => $model->findById($staffId)]);

    case 'update':
        $data = [
            'full_name' => inputValue($input, 'full_name'),
            'phone' => inputValue($input, 'phone'),
            'designation' => inputValue($input, 'designation'),
            'shift' => inputValue($input, 'shift'),
            'experience' => inputValue($input, 'experience'),
            'emergency_contact' => inputValue($input, 'emergency_contact'),
            'address' => inputValue($input, 'address'),
            'workArea' => (isset($input['workArea']) && is_array($input['workArea'])) ? $input['workArea'] : []
        ];

        $checks = [
            Validator::fullName($data['full_name']),
            Validator::phone($data['phone']),
            Validator::designation($data['designation']),
            Validator::shift($data['shift']),
            Validator::experience($data['experience']),
            Validator::emergencyContact($data['emergency_contact'], $data['phone']),
            Validator::workAreas($data['workArea']),
            Validator::address($data['address'])
        ];

        $errors = array_values(array_filter($checks));

        if (!empty($errors)) {
            jsonResponse(['success' => false, 'message' => implode('. ', $errors)]);
        }

        $model->updateProfile($staffId, $data);
        $_SESSION['staff_name'] = $data['full_name'];
        jsonResponse(['success' => true, 'message' => 'Profile updated successfully']);

    case 'change_password':
        $current = isset($input['current_password']) ? (string)$input['current_password'] : '';
        $new = isset($input['new_password']) ? (string)$input['new_password'] : '';
        $confirm = isset($input['confirm_password']) ? (string)$input['confirm_password'] : '';

        if (!password_verify($current, $model->getPasswordHash($staffId))) {
            jsonResponse(['success' => false, 'message' => 'Current password is incorrect']);
        }

        $error = Validator::password($new);

        if ($error === '') {
            $error = Validator::confirmPassword($new, $confirm);
        }

        if ($error !== '') {
            jsonResponse(['success' => false, 'message' => $error]);
        }

        $model->updatePassword($staffId, $new);
        jsonResponse(['success' => true, 'message' => 'Password changed successfully']);

    default:
        jsonResponse(['success' => false, 'message' => 'Unknown action'], 400);
}
