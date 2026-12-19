<?php
require_once __DIR__.'/common.php';
$errors=[];
$email=is_string($_COOKIE['public_user_email'] ?? null)?$_COOKIE['public_user_email']:'';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkCsrf();
    $email=post('email'); $password=is_string($_POST['password'] ?? null)?$_POST['password']:'';
    if (!validEmail($email)) $errors['emailerror']='Enter a valid email.';
    if ($password==='') $errors['passworderror']='Password is required.';
    if (!$errors) {
        [$model,$conn]=database();
        $row=$model->getUserByEmail($conn,$email); $model->closeConn($conn);
        if ($row && password_verify($password,$row['password'])) {
            // Session identifies the authenticated user. Cookie stores email only.
            session_regenerate_id(true);
            $_SESSION['public_user_id']=$row['user_id'];
            $_SESSION['public_user_name']=$row['full_name'];
            $_SESSION['public_user_email']=$row['email'];
            $_SESSION['public_user_type']=$row['user_type'];
            setcookie('public_user_email',post('remember')==='1'?$email:'', ['expires'=>time()+(post('remember')==='1'?604800:-3600),'path'=>'/','httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off']);
            redirect('home.php');
        }
        $errors['general']='Invalid email or password.';
    }
}
