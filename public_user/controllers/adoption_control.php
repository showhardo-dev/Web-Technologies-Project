<?php
require_once __DIR__.'/common.php';
requireLogin();
[$model,$conn]=database();
$errors=[]; $d=[]; $id=(int)get('edit');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkCsrf();
    $id=(int)post('request_id');
    if (post('operation')==='delete') {
        $model->deleteAdoption($conn,userId(),$id);
        $model->closeConn($conn); redirect('adoption_request.php');
    }
    foreach (['animal_id','animal_name','adopter_name','adopter_email','adopter_phone','adopter_address','housing_type','adoption_pet_experience','adoption_reason'] as $k) $d[$k]=post($k);
    $animal=$model->getAnimal($conn,$d['animal_id']);
    if (!$animal || !preg_match('/^A[0-9]{3}$/D',$d['animal_id'])) $errors['animaliderror']='Choose an available animal ID.';
    if (!$animal || $animal['animal_name']!==$d['animal_name']) $errors['animalnameerror']='Animal name must match its ID.';
    if (!validName($d['adopter_name'])) $errors['adopternameerror']='Enter a valid name (5 to 100 letters).';
    if (!validEmail($d['adopter_email'])) $errors['adopteremailerror']='Enter a valid email.';
    if (!validPhone($d['adopter_phone'])) $errors['adopterphoneerror']='Enter a valid Bangladesh phone number.';
    if (strlen($d['adopter_address'])<10 || strlen($d['adopter_address'])>2000) $errors['addresserror']='Address must contain 10 to 2000 characters.';
    if (!validHousing($d['housing_type'])) $errors['adoptionhousingerror']='Select housing type.';
    if (!validExperience($d['adoption_pet_experience'])) $errors['adoptionexperienceerror']='Select pet experience.';
    if (strlen($d['adoption_reason'])<20 || strlen($d['adoption_reason'])>5000) $errors['adoptionreasonerror']='Reason must contain 20 to 5000 characters.';
    if ($id && !$model->getAdoption($conn,userId(),$id)) $errors['general']='Request cannot be edited.';
    if (!$errors) {
        if ($id) { $model->updateAdoption($conn,userId(),$id,$d); $model->closeConn($conn); redirect('adoption_request.php'); }
        $model->insertAdoption($conn,userId(),$d); $model->closeConn($conn); success('adoption_submit.php');
    }
} elseif ($id) {
    $d=$model->getAdoption($conn,userId(),$id);
    if (!$d) { $model->closeConn($conn); http_response_code(404); exit('Pending request not found.'); }
} else {
    $animal=$model->getAnimal($conn,get('animal'));
    $d=['animal_id'=>$animal['animal_id']??'','animal_name'=>$animal['animal_name']??'','adopter_name'=>$_SESSION['public_user_name']??'','adopter_email'=>$_SESSION['public_user_email']??''];
}
$requests=$model->getAdoptions($conn,userId());
$model->closeConn($conn);
