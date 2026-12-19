<?php
// Shared session, validation and output helpers.
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/../models/db.php';
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function post($key) { return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }
function get($key) { return is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : ''; }
function redirect($page) { header('Location: ' . $page); exit; }
function userId() { return (int)($_SESSION['public_user_id'] ?? 0); }
function requireLogin() { if (!userId()) redirect('login.php'); }
function csrf() { if (empty($_SESSION['public_csrf'])) $_SESSION['public_csrf']=bin2hex(random_bytes(32)); return $_SESSION['public_csrf']; }
function checkCsrf() { if (!hash_equals(csrf(), post('csrf'))) { http_response_code(403); exit('Invalid form token. Reload the page.'); } }
function validName($v) { return strlen($v)>=5 && strlen($v)<=100 && preg_match('/^[A-Za-z ]+$/D',$v); }
function validEmail($v) { return strlen($v)<=100 && filter_var($v,FILTER_VALIDATE_EMAIL); }
function validPhone($v) { return preg_match('/^01[3-9][0-9]{8}$/D',$v); }
function validHousing($v) { return in_array($v,['House','Apartment','Other'],true); }
function validExperience($v) { return in_array($v,['Yes','No'],true); }
function success($page) { $_SESSION['public_success']=$page; redirect($page); }
function requireSuccess($page) { if (($_SESSION['public_success'] ?? '') !== $page) redirect('home.php'); unset($_SESSION['public_success']); }
function database() { $model=new mydb(); return [$model,$model->openConn()]; }
