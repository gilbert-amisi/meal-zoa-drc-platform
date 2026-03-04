<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$assignments = array();

$data = MealConnection::connect()->query("SELECT ass.*,prov.name AS provincename, per.user_id, act.code AS codeactivity, act.name AS nameactivity, prod.code AS codeproduct, 
                                            prod.name AS nameproduct, res.code AS coderesult, res.name AS nameresult, sg.code AS codesg, sg.name AS namesg, proj.code AS codeproject, proj.id AS projectId, 
                                            proj.title AS nameproject, prog.code AS codeprogram, prog.title AS nameprogram, ph.name AS phase, act.`status`
                                            FROM assignment ass LEFT JOIN province prov ON ass.province_id=prov.id LEFT JOIN phase ph ON ph.id=ass.phase_id LEFT JOIN activity act ON ass.activity_id=act.id LEFT JOIN product prod ON act.product_id=prod.id LEFT JOIN result res
                                            ON prod.result_id = res.id LEFT JOIN specificgoal sg ON res.specificGoal_id=sg.id LEFT JOIN project proj ON sg.project_id= proj.id
                                            LEFT JOIN program prog ON proj.program_id=prog.id LEFT JOIN performer per ON ass.performer_id = per.id LEFT JOIN user us ON per.user_id=us.id
                                            WHERE act.`status`!='Closed'
                                            ORDER BY act.id");
while ($res=$data->fetch()) {
    $assignments=array_merge($assignments, array(['value'=>$res['id'], 'Province'=>$res['provincename'], 'Areatype'=>$res['ariatype'], 'Area'=>$res['aria'], 'Start'=>$res['start'], 'End'=>$res['end'], 'Instruction'=>$res['instruction'], 'Budget'=>$res['budget'],
                                            'User'=>$res['user_id'], 'Codeactivity'=>$res['codeactivity'], 'Nameactivity'=>$res['nameactivity'], 'Codeproduct'=>$res['codeproduct'], 'Nameproduct'=>$res['nameproduct'],
                                            'Coderesult'=>$res['coderesult'], 'Nameresult'=>$res['nameresult'], 'Codesg'=>$res['codesg'], 'Namesg'=>$res['namesg'], 'Codeproject'=>$res['codeproject'], 'Nameproject'=>$res['nameproject'],
                                            'Codeprogram'=>$res['codeprogram'], 'Nameprogram'=>$res['nameprogram'], 'ProjectId'=>$res['projectId'], 'Phase'=>$res['phase'], 'Status'=>$res['status']]));
}
print( json_encode($assignments));