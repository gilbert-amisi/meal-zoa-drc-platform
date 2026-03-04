<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicators = array();
$assignIndicatorId = $_GET['assignIndicatorId'];

$data = MealConnection::connect()->query("SELECT ass.id, ass.target, SUM(fil.value) AS valuetarget, DATEDIFF(CURRENT_DATE, ass.`start`) AS consumed, DATEDIFF(ass.end, ass.start) AS duration, ass.`end`, ass.`start` 
                                            FROM assignindicator ass LEFT JOIN fillindicator fil ON ass.id = fil.assignindicator_id
                                            WHERE ass.id='{$assignIndicatorId}'
                                            GROUP BY ass.id");
while ($res = $data->fetch()) {
    $indicators = array_merge($indicators, array(['value'=>$res['id'], 'Target'=>$res['target'], 'Valuetarget'=>$res['valuetarget'],
    'Duration'=>$res['duration'], 'Timing'=>round($res['consumed']/$res['duration']*100, 2), 'Achievement'=>round($res['valuetarget']/$res['target']*100, 2) ]));
}
print(json_encode($indicators));