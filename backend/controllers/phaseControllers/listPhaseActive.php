<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$phases = array();
$projectId = $_GET['projectId'];

$data = MealConnection::connect()->query("SELECT ph.id, ph.name FROM phase ph, project pro WHERE ph.status='Active' AND ph.project_id = pro.id AND pro.id='{$projectId}'");
while ($res = $data->fetch()) {
    $phases = array_merge($phases, array(['value'=>$res['id'], 'label'=>$res['name']]));
}
print(json_encode($phases));