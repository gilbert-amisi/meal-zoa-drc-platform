<?php

include '../../models/database/connection.php';
include '../../models/program/program.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$programs = array();

$data = MealConnection::connect()->query("SELECT *, DATEDIFF(end, start) AS duration FROM program");

while ($res = $data->fetch()) {
    $programs = array_merge($programs, array(['value'=>$res['id'], 'label'=>$res['code'], 'Title'=>$res['title'], 'Description'=>$res['description'], 'Start'=>$res['start'], 'End'=>$res['end'], 'Duration'=>$res['duration'], 'Donor'=>$res['donor'], 'Status'=>$res['status']]));
}

print(json_encode($programs));