<?php

include '../../models/database/connection.php';
include '../../models/result/result.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$results = array();
$goal = $_GET['goalId'];

$data = MealConnection::connect()->query("SELECT res.*, sp.code AS goal FROM result AS res, specificgoal AS sp WHERE res.specificGoal_id=sp.id AND sp.id='{$goal}'");

while ($res = $data->fetch()) {
    $results = array_merge($results, array(['value'=>$res['id'], 'label'=>$res['code'], 'Name'=>$res['name'], 'Code'=>['goal']]));
}

print(json_encode($results));