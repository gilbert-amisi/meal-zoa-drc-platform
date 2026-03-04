<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$numbers = array();
$projectId = $_GET['projectId'];

$data = MealConnection::connect()->query("SELECT DISTINCT(
                                            SELECT COUNT(id) 
                                            FROM activity
                                            WHERE `status`='In progress'
                                            ) AS activityinprogress,
                                            (SELECT COUNT(id)
                                            FROM activity 
                                            WHERE `status`='closed') AS closedactivity,
                                            (SELECT COUNT(id)
                                            FROM activity
                                            WHERE DATEDIFF(`end`, CURRENT_DATE)<0 AND `status`='In progress') AS activityinlater,
                                            (SELECT COUNT(id)
                                            FROM activity
                                            ) AS totalofactivity, proj.id AS projectId
                                        FROM activity act LEFT JOIN product prod ON prod.id = act.product_id
                                                                LEFT JOIN result res ON res.id = prod.result_id
                                                                LEFT JOIN specificgoal sg ON sg.id = res.specificGoal_id
                                                                LEFT JOIN project proj ON proj.id = sg.project_id
                                        WHERE proj.id='{$projectId}'
                                        GROUP BY proj.id");

while ($res=$data->fetch()) {
    $numbers=array_merge($numbers, array(['value'=>$res['projectId'],'Activityinprogress'=>$res['activityinprogress'],
                                    'Pourcentageinprogress'=>round($res['activityinprogress']/$res['totalofactivity']*100, 2),
                                    'Activityclosed'=>$res['closedactivity'],
                                    'Pourcentageclosed'=>round($res['closedactivity']/$res['totalofactivity']*100, 2),
                                    'Activitylate'=>$res['activityinlater'],
                                    'Pourcentagelate'=>round($res['activityinlater']/$res['totalofactivity']*100, 2),
                                    'Totalactivity'=>$res['totalofactivity'],
                                    'Pourcentagetotal'=>round($res['totalofactivity']/$res['totalofactivity']*100, 2)]));
}
print(json_encode($numbers));