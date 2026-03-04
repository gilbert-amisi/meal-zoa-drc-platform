<?php

include '../../models/database/connection.php';
include '../../models/specificGoal/specificGoal.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$goals = array();
$project = $_GET['projectId'];

$data = MealConnection::connect()->query("SELECT sp.* FROM specificgoal AS sp, project AS p WHERE sp.project_id=p.id AND p.id='{$project}'");

while ($res = $data->fetch()) {
    $goals = array_merge($goals, array(['value'=>$res['id'], 'label'=>$res['code'], 'Name'=>$res['name']]));
}

print(json_encode($goals));