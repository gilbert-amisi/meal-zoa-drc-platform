<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicators = array();
$specificigoalId = $_GET['goalId'];

$data = MealConnection::connect()->query("SELECT ind.*, sg.code, proj.id AS projectId
                                        FROM indicator ind LEFT JOIN specificgoal sg ON ind.specificgoal_id = sg.id
                                                                    LEFT JOIN project proj ON sg.project_id = proj.id
                                        WHERE sg.id = '{$specificigoalId}'");
while ($res=$data->fetch()) {
    $indicators=array_merge($indicators, array(['value'=>$res['id'], 'label'=>$res['name'], 'Purpose'=>$res['purpose'], 
                    'Type'=>$res['type'], 'Target'=>$res['target'], 'Comment'=>$res['comment'], 
                    'Datasource'=>$res['datasource'], 'Code'=>$res['code'], 'ProjectId'=>$res['projectId'], 'Status'=>$res['status_indi']]));
}
print(json_encode($indicators));