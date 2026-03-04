<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$executions = array();
$assignmentId = $_GET['assignmentId'];

$data = MealConnection::connect()->query("SELECT ex.*  FROM execution ex LEFT JOIN assignment ass ON ex.assignment_id=ass.id WHERE ass.id='{$assignmentId}'");
while ($res=$data->fetch()) {
    $executions=array_merge($executions, array(['value'=>$res['id'], 'Submission'=>$res['date'], 'Date'=>$res['submission'], 'Cost'=>$res['cost'], 
                    'Reference'=>$res['reference'], 'Comment'=>$res['comment'], 'Evidence'=>'http://192.168.1.66/backendzoa/controllers/files/'.$res['evidence'], 
                    'FileName'=>$res['evidence'], 'Mention'=>$res['mention']]));
}
print(json_encode($executions));
