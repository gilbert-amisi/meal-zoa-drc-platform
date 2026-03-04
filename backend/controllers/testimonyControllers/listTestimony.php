<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$testimonies = array();
$projectId = $_GET['projectId'];

$data = MealConnection::connect()->query("SELECT proj.title, proj.projectmanager_id AS manager, pro.name AS provincename, proj.id AS projectid, per.name AS performername, tes.*
                                            FROM testimony tes LEFT JOIN project proj ON proj.id=tes.project_id
                                                                        LEFT JOIN province pro ON pro.id = tes.province_id
                                                                        LEFT JOIN performer per ON per.user_id = tes.user_id
                                            WHERE proj.id = '{$projectId}'
                                            ORDER BY tes.id DESC");
while ($res = $data->fetch()) {
    $testimonies=array_merge($testimonies, array(['value'=>$res['id'], 'Type'=>$res['type'], 'Comment'=>$res['comment'], 'Area'=>$res['area'], 
                            'Typeevidence'=>$res['type_evidence'], 'Evidence'=>'http://192.168.1.66/backendzoa/controllers/files/'.$res['evidence'], 
                            'FileName'=>$res['evidence'], 'Date'=>$res['date'], 'Project'=>$res['title'], 'Province'=>$res['provincename'], 
                            'Performer'=>$res['performername'], 'Sender'=>$res['user_id'], 'Manager'=>$res['manager'], 'Projectid'=>$res['projectid']]));
}
print(json_encode($testimonies));