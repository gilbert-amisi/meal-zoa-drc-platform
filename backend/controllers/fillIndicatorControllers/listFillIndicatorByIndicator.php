<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$executions = array();
$indicatorId = $_GET['indicatorId'];

$data = MealConnection::connect()->query("SELECT fil.*, per.name, ind.name AS nameofindicator, ind.`type`
                                            FROM fillindicator fil LEFT JOIN assignindicator ass ON fil.assignindicator_id = ass.id
                                                                        LEFT JOIN indicator ind ON ass.indicator_id = ind.id
                                                                        LEFT JOIN performer per ON ass.performer_id = per.id
                                            WHERE ind.id = '{$indicatorId}'");
while ($res=$data->fetch()) {
    $executions = array_merge($executions, array(['value'=>$res['id'], 'Achieved'=>$res['value'], 'Date'=>$res['date'], 'Comment'=>$res['comment'],
    'Evidence'=>'http://192.168.1.66/backendzoa/controllers/files/'.$res['evidence'], 'FileName'=>$res['evidence'], 'Perfomer'=>$res['name'],
    'Indicator'=>$res['nameofindicator'], 'Type'=>$res['type'], 'Note'=>$res['note']]));
}
print(json_encode($executions));