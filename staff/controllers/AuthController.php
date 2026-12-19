<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../models/Validator.php';
require_once __DIR__ . '/../models/StaffModel.php';

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    header('Location: ../views/login.php');
    exit;
}

if ($action !== 'login' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/login.php');
    exit;
}

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$userType = isset($_POST['user_type']) ? trim($_POST['user_type']) : '';
$remember = isset($_POST['remember']);

$errors = [];

if (empty($email)) {
    $errors['email'] = 'Email cannot be empty';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Enter a valid email address';
}

if (empty($password)) {
    $errors['password'] = 'Password cannot be empty';
} elseif (strlen($password) < 6) {
    $errors['password'] = 'Password must contain at least 6 characters';
}

if (empty($userType)) {
    $errors['user_type'] = 'Please select a user category';
} elseif (strcmp($userType, 'Staff') !== 0) {
    $errors['user_type'] = 'Invalid user category';
}

if (empty($errors)) {
    $model = new StaffModel();
    $staff = $model->findByEmail($email);

    if (!$staff || !password_verify($password, $staff['password'])) {
        $errors['login'] = 'Invalid email or password';
    }
}

if (!empty($errors)) {
    setFlash(['errors' => $errors, 'old' => ['email' => $email, 'user_type' => $userType]]);
    header('Location: ../views/login.php');
    exit;
}

session_regenerate_id(true);
$_SESSION['staff_id'] = $staff['id'];
$_SESSION['staff_name'] = $staff['full_name'];
$_SESSION['last_login'] = isset($_COOKIE['staff_last_login']) ? $_COOKIE['staff_last_login'] : 'This is your first login';

setcookie('staff_last_login', date('d M Y, h:i A'), time() + 60 * 60 * 24 * 30, '/');

if ($remember) {
    setcookie('staff_remember_email', $email, time() + 60 * 60 * 24 * 7, '/');
} else {
    setcookie('staff_remember_email', '', time() - 3600, '/');
}

header('Location: ../views/dashboard.php');
exit;
