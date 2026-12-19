<?php
require_once __DIR__.'/common.php';
[$model,$conn]=database();
$search=get('search'); $type=get('type');
$animals=($search!=='' || $type!=='')?$model->searchAnimals($conn,$search,$type):$model->getAnimals($conn);
$model->closeConn($conn);
