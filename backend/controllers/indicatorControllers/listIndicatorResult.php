<?php

include '../../models/database/connection.php';
include '../../models/indicator/indicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicators = array();
$resultId = $_GET['resultId'];

$data = MealConnection::connect()->query("SELECT i.*, res.code, proj.id AS projectId
                                            FROM indicator i  LEFT JOIN result res ON i.result_id = res.id
                                                                        LEFT JOIN specificgoal sg ON res.specificGoal_id = sg.id
                                                                        LEFT JOIN project proj ON sg.project_id = proj.id
                                            WHERE res.id= '{$resultId}'");
while ($res=$data->fetch()) {
    $indicators=array_merge($indicators, array(['value'=>$res['id'], 'label'=>$res['name'], 'Purpose'=>$res['purpose'], 
                                'Type'=>$res['type'], 'Target'=>$res['target'], 
                                'Comment'=>$res['comment'], 'Datasource'=>$res['datasource'], 'Code'=>$res['code'],
                            'ProjectId'=>$res['projectId'], 'Status'=>$res['status_indi']]));
}
print(json_encode($indicators));