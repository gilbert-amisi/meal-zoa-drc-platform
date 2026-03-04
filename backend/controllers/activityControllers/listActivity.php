<?php

include '../../models/database/connection.php';
include '../../models/activity/activity.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$activities = array();
$productId = $_GET['productId'];

$data = MealConnection::connect()->query("SELECT a.*, p.code AS prod, pro.id AS projectId
                                            FROM activity a, product p, result res, specificgoal sp, project pro 
                                            WHERE a.product_id=p.id AND p.result_id=res.id AND res.specificGoal_id=sp.id AND sp.project_id=pro.id AND p.id = '{$productId}'");
while ($res = $data->fetch()) {
    $activities = array_merge($activities, array(['value'=>$res['id'], 'label'=>$res['code'], 'Name'=>$res['name'], 'Start'=>$res['start'], 'End'=>$res['end'], 'Budget'=>$res['budget'], 'Product'=>$res['prod'], 'Status'=>$res['status'], 'ProjectId'=>$res['projectId']]));
}

print(json_encode($activities));