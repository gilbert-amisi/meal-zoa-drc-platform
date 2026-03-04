<?php

include '../../models/database/connection.php';
include '../../models/indicator/indicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicators = array();
$projectId = $_GET['projectId'];

$data = MealConnection::connect()->query("SELECT ind.name, ind.purpose, ind.target, ind.`comment`,
                                            CASE
                                                WHEN ind.`type`='Percentage' AND ind.purpose='Increase' THEN AVG(fil.value)
                                                WHEN ind.`type`='Percentage' AND ind.purpose='Reduce' THEN AVG(fil.value)
                                                WHEN ind.`type`='Number' AND ind.purpose='Increase' THEN SUM(fil.value)
                                            ELSE SUM(fil.value)
                                            END AS achivement
                                            FROM fillindicator fil, assignindicator ass, indicator ind, product prod, result res, specificgoal sg, project proj
                                            WHERE (fil.assignindicator_id = ass.id AND ass.indicator_id=ind.id AND proj.id='{$projectId}') AND   
                                                    ((ind.product_id=prod.id AND prod.result_id = res.id AND res.specificGoal_id = sg.id AND sg.project_id=proj.id) OR 
                                                    (ind.result_id=prod.id AND prod.result_id = res.id AND res.specificGoal_id = sg.id AND sg.project_id=proj.id)  OR
                                                    (ind.specificgoal_id = sg.id AND sg.project_id = proj.id))
                                            GROUP BY ind.id");

while ($res = $data->fetch()) {
    if($res['purpose']=='Increase') {
        $performance = round($res['achivement']/$res['target']*100, 2);
        $ecart = round($res['achivement']-$res['target'], 2);
    } else {
        $performance = round($res['target']/$res['achivement']*100, 2);
        $ecart = round($res['target']-$res['achivement'], 2);
    }
    $indicators = array_merge($indicators, array(['name'=>$res['name'], 'Purpose'=>$res['purpose'], 'Target'=>$res['target'], 
                            'Achieved'=>round($res['achivement'], 2),'Performance'=>$performance, 'Ecart'=>$ecart, 'Comment'=>""]));
}

print(json_encode($indicators));