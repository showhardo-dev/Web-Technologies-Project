<?php
require_once __DIR__.'/common.php';
$errors=[]; $d=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkCsrf();
    foreach (['full_name','email','phone','address','user_type','preferred_animal','pet_experience','housing_type','donation_interest'] as $k) $d[$k]=post($k);
    $password=is_string($_POST['password'] ?? null)?$_POST['password']:'';
    $confirm=is_string($_POST['confirm_password'] ?? null)?$_POST['confirm_password']:'';
    // Server-side validation works even when JavaScript is disabled.
    if (!validName($d['full_name'])) $errors['nameerror']='Enter 5 to 100 letters and spaces.';
    if (!validEmail($d['email'])) $errors['emailerror']='Enter a valid email address.';
    if (strlen($password)<6 || strlen($password)>72 || !preg_match('/[0-9]/',$password) || strpos($password,"\0")!==false) $errors['passworderror']='Password must contain 6 to 72 characters and a number.';
    if ($confirm==='' || $password!==$confirm) $errors['confirmerror']='Passwords must match.';
    if (!validPhone($d['phone'])) $errors['phoneerror']='Enter a valid Bangladesh phone number.';
    if (strlen($d['address'])>2000) $errors['addresserror']='Address is too long.';
    if (!in_array($d['user_type'],['Donor','Adopter','Both'],true)) $errors['usertypeerror']='Please select a user type.';
    if (!in_array($d['preferred_animal'],['Dog','Cat','Bird','Other'],true)) $errors['animalerror']='Please select an animal type.';
    if (!validExperience($d['pet_experience'])) $errors['experienceerror']='Please select pet experience.';
    if (!validHousing($d['housing_type'])) $errors['housingerror']='Please select housing type.';
    if (in_array($d['user_type'],['Donor','Both'],true) && $d['donation_interest']!=='1') $errors['donationerror']='Please select donation interest.';
    if (!$errors) {
        try {
            [$model,$conn]=database();
            $model->insertUser($conn,$d['full_name'],$d['email'],password_hash($password,PASSWORD_DEFAULT),$d['phone'],$d['address'],$d['user_type'],$d['preferred_animal'],$d['pet_experience'],$d['housing_type'],(int)($d['donation_interest']==='1'));
            $model->closeConn($conn);
            success('submit.php');
        } catch (mysqli_sql_exception $ex) {
            $errors[$ex->getCode()===1062?'emailerror':'general']=$ex->getCode()===1062?'Email already registered.':'Database error. Check setup.';
        }
    }
}
