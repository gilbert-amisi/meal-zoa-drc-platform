<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$donnees = array();

$projectId = $_GET['projectId'];
$data=MealConnection::connect()->query("SELECT DISTINCT(
                                          SELECT COUNT(id) 
                                          FROM activity
                                          ) AS projectactivity,
                                          (SELECT COUNT(id)
                                          FROM activity 
                                          WHERE `status`='closed') AS closedactivity,
                                          SUM(ex.cost) AS costofactivity, proj.budget AS budgetofproject, DATEDIFF(CURRENT_DATE, proj.start) AS consumed, 
                                                  DATEDIFF(proj.end, proj.start) AS duration,
                                          (SELECT COUNT(compter)
                                          FROM(
                                            SELECT COUNT(ind.id) AS compter, ind.target, AVG(fil.value)
                                            FROM fillindicator fil, assignindicator ass, indicator ind
                                            WHERE fil.assignindicator_id = ass.id AND ass.indicator_id = ind.id AND ind.purpose='Reduce'
                                            GROUP BY ind.id
                                            HAVING AVG(fil.value) <= ind.target) AS T
                                          ) AS countindireduce,
                                          (SELECT COUNT(compter)
                                          FROM(
                                            SELECT COUNT(ind.id) AS compter, ind.target, AVG(fil.value)
                                            FROM fillindicator fil, assignindicator ass, indicator ind
                                            WHERE fil.assignindicator_id = ass.id AND ass.indicator_id = ind.id AND ind.purpose='Increase'
                                            GROUP BY ind.id
                                            HAVING AVG(fil.value) >= ind.target) AS T
                                          ) AS countindiincrease,
                                          (SELECT COUNT(id)
                                          FROM indicator
                                          ) AS totalind
                                        FROM execution ex LEFT JOIN assignment ass ON ass.id = ex.assignment_id
                                                              LEFT JOIN activity act ON act.id = ass.activity_id
                                                              LEFT JOIN product prod ON prod.id = act.product_id
                                                              LEFT JOIN result res ON res.id = prod.result_id
                                                              LEFT JOIN specificgoal sg ON sg.id = res.specificGoal_id
                                                              LEFT JOIN project proj ON proj.id = sg.project_id
                                        WHERE proj.id='{$projectId}'
                                        GROUP BY proj.id");
while($res = $data->fetch()){
    $donnees = array_merge($donnees, array(round($res['closedactivity']/$res['projectactivity']*100, 2),
                                            round(($res['countindireduce']+$res['countindiincrease'])/$res['totalind']*100, 2),                    
                                            round($res['costofactivity']/$res['budgetofproject']*100, 2),
                                            round($res['consumed']/$res['duration']*100, 2)));
}
$series = array(
  [
    'name' => 'Pourcentage',
  'data' => $donnees
  ]
);
$dataS2 = array([
  'series' => $series
]);
print(json_encode($dataS2));
