<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$activity = array();
$projectId = $_GET['projectId'];

$data = MealConnection::connect()->query("SELECT act.name, act.budget, DATEDIFF(act.`end`, act.`start`) AS duration,
                                            act.`status`, SUM(ex.cost) AS executioncost
                                            FROM execution ex LEFT JOIN assignment ass ON ex.assignment_id = ass.id
                                                            LEFT JOIN activity act ON ass.activity_id = act.id
                                                            LEFT JOIN product prod ON act.product_id = prod.id
                                                            LEFT JOIN result res ON prod.result_id = res.id
                                                            LEFT JOIN specificgoal sg ON res.specificGoal_id = sg.id
                                                            LEFT JOIN project proj ON sg.project_id = proj.id
                                            WHERE proj.id = '{$projectId}'
                                            GROUP BY act.id");

while ($res = $data->fetch()) {
    $activity = array_merge($activity, array(['name'=>$res['name'], 'Budget'=>$res['budget'], 'Consumed'=>$res['executioncost'],
                    'Rate'=>round($res['budget']/$res['executioncost']*100, 2), 'Ecart'=>round($res['budget']-$res['executioncost'], 2),
                    'Duration'=>$res['duration'], 'Status'=>$res['status'], 'Comment'=>""]));
}
print(json_encode($activity));