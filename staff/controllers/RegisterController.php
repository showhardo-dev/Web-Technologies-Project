<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/Validator.php';
require_once __DIR__ . '/../models/StaffModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/staffregister.php');
    exit;
}

$fields = ['full_name', 'email', 'phone', 'staff_id', 'designation', 'shift', 'joining_date', 'experience', 'nid', 'emergency_contact', 'address'];
$data = [];

foreach ($fields as $field) {
    $data[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : '';
}

$data['password'] = isset($_POST['password']) ? $_POST['password'] : '';
$confirm = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
$data['workArea'] = (isset($_POST['workArea']) && is_array($_POST['workArea'])) ? $_POST['workArea'] : [];

$checks = [
    'full_name' => Validator::fullName($data['full_name']),
    'email' => Validator::email($data['email']),
    'phone' => Validator::phone($data['phone']),
    'password' => Validator::password($data['password']),
    'confirm_password' => Validator::confirmPassword($data['password'], $confirm),
    'staff_id' => Validator::staffId($data['staff_id']),
    'designation' => Validator::designation($data['designation']),
    'shift' => Validator::shift($data['shift']),
    'joining_date' => Validator::joiningDate($data['joining_date']),
    'experience' => Validator::experience($data['experience']),
    'nid' => Validator::nid($data['nid']),
    'emergency_contact' => Validator::emergencyContact($data['emergency_contact'], $data['phone']),
    'workArea' => Validator::workAreas($data['workArea']),
    'address' => Validator::address($data['address'])
];

$errors = [];

foreach ($checks as $field => $message) {
    if ($message !== '') {
        $errors[$field] = $message;
    }
}

$model = new StaffModel();

if (!isset($errors['email']) && $model->emailExists($data['email'])) {
    $errors['email'] = 'This email is already registered';
}

if (!isset($errors['staff_id']) && $model->staffCodeExists($data['staff_id'])) {
    $errors['staff_id'] = 'This Staff ID is already registered';
}

if (!empty($errors)) {
    $old = $_POST;
    unset($old['password'], $old['confirm_password']);
    setFlash(['errors' => $errors, 'old' => $old]);
    header('Location: ../views/staffregister.php');
    exit;
}

$model->create($data);
setFlash(['success' => 'Registration Successful! You can login now.']);
header('Location: ../views/login.php');
exit;
