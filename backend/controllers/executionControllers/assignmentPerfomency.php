<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$executions = array();
$assignmentId = $_GET['assignmentId'];

$data_cost = MealConnection::connect()->query("SELECT ass.id, ass.budget, SUM(ex.cost) AS cost, DATEDIFF(CURRENT_DATE, ass.start) AS consumed, DATEDIFF(ass.end, ass.start) AS duration, ass.`end`, ass.`start` FROM assignment ass LEFT JOIN execution ex ON ass.id = ex.assignment_id WHERE ass.id='{$assignmentId}' GROUP BY ass.id");
while ($res = $data_cost->fetch()) {
    $executions=array_merge($executions, array(['value'=>$res['id'],'Budget'=>$res['budget'], 'Cost'=>$res['cost'], 'Consumed'=>$res['consumed'], 'Duration'=>$res['duration'], 'Timing'=>round($res['consumed']/$res['duration']*100, 2), 'Budgeting'=>round($res['cost']/$res['budget']*100, 2)]));
}
print(json_encode($executions));

