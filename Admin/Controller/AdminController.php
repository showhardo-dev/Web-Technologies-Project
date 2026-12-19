<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../Model/AdminModel.php';

class AdminController
{
    private $model;
    public function __construct()
    {
        adminRequireLogin();
        try {
            $this->model = new AdminModel();
        } catch (Throwable $e) {
            http_response_code(503);
            exit('Database unavailable. Start MySQL and import the project SQL files.');
        }
    }
    private function flash($key, $value = null)
    {
        if ($value !== null) {
            $_SESSION['admin_flash_'.$key] = $value;
            header('Location: '.$key.'.php');
            exit;
        }
        $msg = $_SESSION['admin_flash_'.$key] ?? '';
        unset($_SESSION['admin_flash_'.$key]);
        return $msg;
    }
    public function handleManageUser()
    {
        $old = ['fullname'=>'','usertype'=>'','email'=>'','phone'=>''];
        $errors = array_fill_keys(array_merge(array_keys($old), ['password']), '');
        $editId = ''; $formError = '';
        $successMsg = $this->flash('manage_user');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $editId = adminInput('edit_id');
            $result = $this->model->validateUserForm($_POST, $editId !== '');
            $old = $result['data']; $errors = $result['errors'];
            if (!adminValidCsrf()) $formError = 'Session expired. Please try again.';
            elseif ($editId !== '' && (!ctype_digit($editId) || (int)$editId < 1)) $formError = 'Invalid user ID.';
            elseif ($result['isValid']) {
                try {
                    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
                    if ($this->model->saveUser($old, $editId, $password)) $this->flash('manage_user', 'User saved successfully.');
                    $formError = 'User not found.';
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() === 1062) $errors['email'] = 'Email is already registered.';
                    else $formError = 'Could not save user. Check the database setup.';
                }
            }
        }
        return compact('old','errors','editId','successMsg','formError');
    }
    public function handleAnimalRecords()
    {
        $old = ['animalid'=>'','age'=>'','animalname'=>'','image_url'=>'','species'=>'','health'=>'','breed'=>'','adoption'=>'Available','gender'=>'','temperament'=>''];
        $errors = array_fill_keys(array_keys($old), '');
        $editId = ''; $formError = '';
        $successMsg = $this->flash('animal_records');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $editId = adminInput('edit_id');
            $result = $this->model->validateAnimalForm($_POST);
            $old = $result['data']; $errors = $result['errors'];
            if (!adminValidCsrf()) $formError = 'Session expired. Please try again.';
            elseif ($result['isValid']) {
                try {
                    if ($this->model->saveAnimal($old, $editId)) $this->flash('animal_records','Animal record saved successfully.');
                    $formError = 'Animal not found or ID cannot be changed.';
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() === 1062) $errors['animalid'] = 'Animal ID already exists.';
                    else $formError = 'Could not save animal. Check the database setup.';
                }
            }
        }
        return compact('old','errors','editId','successMsg','formError');
    }
    public function handleViewReports()
    {
        $type = adminInput('admin_report_type', $_COOKIE);
        if (!in_array($type, ['Animal Report','User Report','Adoption Report','Health Report','Donation Report'], true)) $type = 'Animal Report';
        $old = ['report_type'=>$type,'start_date'=>'','end_date'=>'','status'=>'All'];
        $errors = array_fill_keys(array_keys($old),'');
        $successMsg = $this->flash('view_reports'); $formError = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->model->validateReportFilter($_POST);
            $old = $result['data']; $errors = $result['errors'];
            if (!adminValidCsrf()) $formError = 'Session expired. Please try again.';
            elseif ($result['isValid']) {
                try {
                    $this->model->makeReport($old);
                    adminCookie('admin_report_type',$old['report_type']);
                    $this->flash('view_reports','Report generated successfully.');
                } catch (mysqli_sql_exception $e) {
                    $formError = 'Could not generate report. Check the database setup.';
                }
            }
        }
        $statuses = $this->model->reportStatuses($old['report_type']);
        $summary = $this->model->getSummaryCounts();
        return compact('old','errors','successMsg','formError','statuses','summary');
    }
}
