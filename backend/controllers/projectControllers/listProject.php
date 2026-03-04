<?php

include '../../models/database/connection.php';
include '../../models/project/project.php';

$request_body = file_get_contents("php://input");
$fd = json_decode($request_body, true);
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$projects = array();
$program = $_GET['idProgram'];

$data = MealConnection::connect()->query("SELECT p.*, DATEDIFF(p.`end`, p.`start`) AS duration, manager.name AS name, manager.phone AS phone, manager.email AS email, manager.user_id AS user
                                            FROM project AS p, program AS pro, projectmanager AS manager 
                                            WHERE p.program_id=pro.id AND p.projectmanager_id=manager.id AND pro.id='{$program}'");

while ($res = $data->fetch()) {
    $projects=array_merge($projects, array(['value'=>$res['id'], 'label'=>$res['code'], 'Title'=>$res['title'], 'Goal'=>$res['goal'], 
                        'Description'=>$res['description'], 'Start'=>$res['start'], 'End'=>$res['end'], 'Budget'=>$res['budget'], 
                        'Sectors'=>$res['sectors'], 'Status'=>$res['status'], 'Duration'=>$res['duration'], 'Name'=>$res['name'], 
                        'Phone'=>$res['phone'], 'Email'=>$res['phone'], 'userId'=>$res['user']]));
}

print(json_encode($projects));