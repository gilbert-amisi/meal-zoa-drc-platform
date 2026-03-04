<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$assignments = array();

$data = MealConnection::connect()->query("SELECT ai.*, prov.name AS provincename, per.user_id, ind.target AS targetindicator, ind.name AS nameindicator,
                                            proj.code AS codeproject, proj.id AS projectId, proj.title AS titleproject,
                                            ph.name AS phase, ind.`type` AS typeindicator
                                            FROM assignindicator ai LEFT JOIN province prov ON ai.province_id=prov.id 
                                                        LEFT JOIN phase ph ON ph.id=ai.phase_id
                                                        LEFT JOIN performer per ON ai.performer_id = per.id 
                                                        LEFT JOIN indicator ind ON ai.indicator_id=ind.id 
                                                        LEFT JOIN project proj ON ph.project_id = proj.id
                                            WHERE ind.status_indi = 'In progress'
                                            ORDER BY ind.id");
while ($res=$data->fetch()) {
    $assignments=array_merge($assignments, array(['value'=>$res['id'], 'Province'=>$res['provincename'], 'Areatype'=>$res['areatype'], 'Area'=>$res['area'], 'Start'=>$res['start'], 'End'=>$res['end'], 'Instruction'=>$res['instruction'], 'Target'=>$res['target'],
                                            'User'=>$res['user_id'], 'Targetindicator'=>$res['targetindicator'], 'Nameindicator'=>$res['nameindicator'], 'Phase'=>$res['phase'], 'Typeindicator'=>$res['typeindicator'],
                                        'Projectid'=>$res['projectId'], 'Codeproject'=>$res['codeproject'], 'Titleproject'=>$res['titleproject']]));
}
print( json_encode($assignments));