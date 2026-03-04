<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$executions = array();
$activityId = $_GET['activityId'];

$data = MealConnection::connect()->query("SELECT ex.*, per.name, act.name AS nameofactivity
                                            FROM execution ex LEFT JOIN assignment ass ON ex.assignment_id = ass.id
                                                                        LEFT JOIN activity act ON ass.activity_id = act.id
                                                                        LEFT JOIN performer per ON ass.performer_id = per.id
                                            WHERE act.id='{$activityId}'
                                        ");

while ($res=$data->fetch()) {
    $executions = array_merge($executions, array(['value'=>$res['id'], 'Date'=>$res['date'], 'Cost'=>$res['cost'], 
                    'Reference'=>$res['reference'], 'Comment'=>$res['comment'], 
                    'Evidence'=>'http://192.168.1.66/backendzoa/controllers/files/'.$res['evidence'], 'FileName'=>$res['evidence'], 
                    'Performer'=>$res['name'], 'Activity'=>$res['nameofactivity'], 'Mention'=>$res['mention']]));
}

print(json_encode($executions));