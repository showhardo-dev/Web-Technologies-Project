<?php
require_once __DIR__.'/Controller/auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !adminValidCsrf()) {
    http_response_code(403);
    exit('Invalid logout request.');
}
foreach (array_keys($_SESSION) as $key) {
    if (strpos($key, 'admin_') === 0) unset($_SESSION[$key]);
}
session_regenerate_id(true);
header('Location: login.php');
exit;
