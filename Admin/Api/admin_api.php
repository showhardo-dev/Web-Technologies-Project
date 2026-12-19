<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
require_once __DIR__.'/../Controller/auth.php';
adminRequireLogin(true);
require_once __DIR__.'/../Model/AdminModel.php';
function respond($ok, $data, $code = 200) {
    http_response_code($code);
    echo json_encode(array_merge(['ok'=>$ok],$data), JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
$action = adminInput('action', $_GET);
$method = $_SERVER['REQUEST_METHOD'];
try {
    $model = new AdminModel();
    if ($method === 'GET') {
        $q = substr(adminInput('q', $_GET),0,100);
        switch ($action) {
            case 'list_animals': respond(true,['data'=>$model->getAnimals($q)]);
            case 'list_users': respond(true,['data'=>$model->getUsers($q)]);
            case 'list_reports': respond(true,['data'=>$model->getReports(),'summary'=>$model->getSummaryCounts()]);
        }
    }
    if ($method === 'POST') {
        if (!adminValidCsrf()) respond(false,['message'=>'Session expired. Reload and try again.'],403);
        $id = adminInput('id');
        $ok = false;
        if ($action === 'delete_animal' && preg_match('/^A[0-9]{3}$/D',$id)) $ok = $model->deleteAnimal($id);
        elseif ($action === 'delete_user' && ctype_digit($id) && (int)$id > 0) $ok = $model->deleteUser($id);
        elseif ($action === 'delete_report' && preg_match('/^[a-f0-9]{8}$/D',$id)) $ok = $model->deleteReport($id);
        else respond(false,['message'=>'Invalid request.'],400);
        respond($ok,['message'=>$ok ? 'Record deleted.' : 'Record not found or linked to care records.'], $ok ? 200 : 409);
    }
    respond(false,['message'=>'Invalid API action.'],400);
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1451) respond(false,['message'=>'Cannot delete: other records reference this item.'],409);
    respond(false,['message'=>'Database error. Check the project SQL files.'],500);
} catch (Throwable $e) {
    respond(false,['message'=>'Could not process the request.'],500);
}
