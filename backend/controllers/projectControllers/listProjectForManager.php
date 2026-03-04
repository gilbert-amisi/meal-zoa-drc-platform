<?php

include '../../models/database/connection.php';
include '../../models/project/project.php';

$request_body = file_get_contents("php://input");
$fd = json_decode($request_body, true);
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$projects = array();
$program = $_GET['idProgram'];
$userId = $_GET['userId'];

$data = MealConnection::connect()->query("SELECT proj.id, proj.code
                                            FROM project proj LEFT JOIN projectmanager pm ON proj.projectmanager_id = pm.id
                                                                        LEFT JOIN program pro ON proj.program_id = pro.id
                                            WHERE pm.user_id = '{$userId}' AND pro.id = '{$program}'");

while ($res = $data->fetch()) {
    $projects=array_merge($projects, array(['value'=>$res['id'], 'label'=>$res['code']]));
}

print(json_encode($projects));