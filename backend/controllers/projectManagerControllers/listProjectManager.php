<?php

include '../../models/database/connection.php';
include '../../models/projectManager/projectManager.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$managers = array();

$data = MealConnection::connect()->query("SELECT * FROM projectmanager");

while ($res = $data->fetch()) {
    $managers = array_merge($managers, array(['value'=>$res['id'], 'label'=>$res['name'], 'Email'=>$res['email'], 'Phone'=>$res['phone']]));
}

print(json_encode($managers));