<?php

include '../../models/database/connection.php';
include '../../models/indicator/indicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicators = array();
$productId = $_GET['productId'];

$data = MealConnection::connect()->query("SELECT i.*, p.code, proj.id AS projectId
                                            FROM indicator i LEFT JOIN product p ON i.product_id = p.id
                                                                        LEFT JOIN result res ON p.result_id=res.id
                                                                        LEFT JOIN specificgoal sg ON res.specificGoal_id = sg.id
                                                                        LEFT JOIN project proj ON sg.project_id = proj.id
                                            WHERE p.id = '{$productId}'");
while ($res=$data->fetch()) {
    $indicators=array_merge($indicators, array(['value'=>$res['id'], 'label'=>$res['name'], 'Purpose'=>$res['purpose'], 
                    'Type'=>$res['type'], 'Target'=>$res['target'], 'Comment'=>$res['comment'], 
                    'Datasource'=>$res['datasource'], 'Code'=>$res['code'], 'ProjectId'=>$res['projectId'], 'Status'=>$res['status_indi']]));
}
print(json_encode($indicators));