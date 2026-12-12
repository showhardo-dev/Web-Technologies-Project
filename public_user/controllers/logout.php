<?php
require_once __DIR__.'/common.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit; }
checkCsrf();
// Remove only this module's session values, not group mates' sessions.
foreach (array_keys($_SESSION) as $key) if (strpos($key,'public_')===0) unset($_SESSION[$key]);
session_regenerate_id(true);
redirect('../views/login.php');
