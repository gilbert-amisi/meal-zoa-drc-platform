<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$projects = array();
$userId = $_GET['userId'];

$data = MealConnection::connect()->query("SELECT DISTINCT pro.id, pro.code, pro.title
                                            FROM assignment ass LEFT JOIN phase ph ON ass.phase_id=ph.id
                                                                        LEFT JOIN project pro ON pro.id = ph.project_id
                                                                        LEFT JOIN performer per ON per.id = ass.performer_id
                                            WHERE per.user_id='{$userId}'");
while ($res = $data->fetch()) {
    $projects=array_merge($projects, array(['value'=>$res['id'], 'label'=>$res['title'], 'Code'=>$res['code']]));
}
print(json_encode($projects));