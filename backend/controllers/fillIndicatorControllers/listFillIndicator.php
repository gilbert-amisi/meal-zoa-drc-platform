<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$fills = array();
$assignIndicatorId = $_GET['assignIndicatorId'];

$data = MealConnection::connect()->query("SELECT fil.* FROM fillindicator fil LEFT JOIN assignindicator ai ON fil.assignindicator_id=ai.id WHERE ai.id='{$assignIndicatorId}'");
while ($res=$data->fetch()) {
    $fills=array_merge($fills, array(['Id'=>$res['id'], 'Target'=>$res['value'], 'Datasource'=>$res['dataSource'], 'Date'=>$res['date'], 
                            'Comment'=>$res['comment'],'Evidence'=>'http://192.168.1.66/backendzoa/controllers/files/'.$res['evidence'],  
                            'FileName'=>$res['evidence'], 'Note'=>$res['note']]));
}
print(json_encode($fills));