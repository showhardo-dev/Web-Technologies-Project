<?php
require_once __DIR__.'/common.php';
requireLogin();
[$model,$conn]=database();
$errors=[]; $d=['donor_name'=>$_SESSION['public_user_name']??'','donor_email'=>$_SESSION['public_user_email']??''];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkCsrf();
    foreach (['donor_name','donor_email','donor_phone','donation_type','amount_quantity','payment_method','description'] as $k) $d[$k]=post($k);
    if (!validName($d['donor_name'])) $errors['donornameerror']='Enter a valid name (5 to 100 letters).';
    if (!validEmail($d['donor_email'])) $errors['donoremailerror']='Enter a valid email.';
    if (!validPhone($d['donor_phone'])) $errors['donorphoneerror']='Enter a valid Bangladesh phone number.';
    if (!in_array($d['donation_type'],['Money','Food','Medicine','Animal Supplies'],true)) $errors['donationtypeerror']='Select donation type.';
    if ($d['amount_quantity']==='' || strlen($d['amount_quantity'])>100) $errors['amounterror']='Enter amount or quantity (maximum 100 characters).';
    elseif ($d['donation_type']==='Money' && (!preg_match('/^[0-9]{1,9}(\.[0-9]{1,2})?$/D',$d['amount_quantity']) || (float)$d['amount_quantity']<=0)) $errors['amounterror']='Enter a positive money amount.';
    if (!in_array($d['payment_method'],['Cash','bKash','Bank'],true)) $errors['paymenterror']='Select payment method.';
    if (strlen($d['description'])<10 || strlen($d['description'])>5000) $errors['descriptionerror']='Description must contain 10 to 5000 characters.';
    if (!$errors) { $model->insertDonation($conn,userId(),$d); $model->closeConn($conn); success('donation_submit.php'); }
}
$donations=$model->getDonations($conn,userId()); $model->closeConn($conn);
