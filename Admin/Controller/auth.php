<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
header('Cache-Control: no-store');
function adminEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function adminInput($key, $source = null) {
    $source = $source ?? $_POST;
    return is_string($source[$key] ?? null) ? trim($source[$key]) : '';
}
function adminCsrf() {
    if (empty($_SESSION['admin_csrf'])) $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['admin_csrf'];
}
function adminValidCsrf() {
    return hash_equals(adminCsrf(), adminInput('csrf'));
}
function adminLoggedIn() {
    return !empty($_SESSION['admin_id']);
}
function adminRequireLogin($api = false) {
    if (adminLoggedIn()) return;
    if ($api) {
        http_response_code(401);
        echo json_encode(['ok'=>false,'message'=>'Please log in again.']);
    } else {
        header('Location: login.php');
    }
    exit;
}
function adminCookie($name, $value, $days = 7) {
    setcookie($name, $value, ['expires'=>time()+86400*$days,'path'=>'/','httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
}
function adminLocalSetup() {
    return in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true);
}
