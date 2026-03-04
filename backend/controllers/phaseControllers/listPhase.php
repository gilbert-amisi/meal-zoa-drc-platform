<?php

include '../../models/database/connection.php';
include '../../models/phase/phase.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$phases = array();
$projectId = $_GET['projectId'];

$data = MealConnection::connect()->query("SELECT p.* FROM phase p LEFT JOIN project pro ON p.project_id=pro.id AND pro.id = '{$projectId}'");
while ($res = $data->fetch()) {
    $phases = array_merge($phases, array(['value'=>$res['id'], 'label'=>$res['name'], 'Start'=>$res['start'], 'End'=>$res['end'], 'Status'=>$res['status']]));
}
print(json_encode($phases));