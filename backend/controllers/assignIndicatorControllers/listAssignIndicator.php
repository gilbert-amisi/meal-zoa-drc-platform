<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$assignments = array();
$indicatorId = $_GET['indicatorId'];

$data = MealConnection::connect()->query("SELECT ass.*, pro.name AS provincename, per.name AS performername, ph.name AS phase 
                                            FROM assignindicator ass LEFT JOIN performer per ON ass.performer_id = per.id 
                                                                                        LEFT JOIN province pro ON ass.province_id=pro.id 
                                                                                        LEFT JOIN indicator act ON ass.indicator_id=act.id
                                                                                        LEFT JOIN phase ph ON ass.phase_id=ph.id
                                            WHERE act.id='{$indicatorId}'");
while ($res=$data->fetch()) {
    $assignments=array_merge($assignments, array(['value'=>$res['id'], 'Performer'=>$res['performername'], 'Province'=>$res['provincename'], 'Areatype'=>$res['areatype'], 'Area'=>$res['area'], 'Start'=>$res['start'], 'End'=>$res['end'], 'Instruction'=>$res['instruction'], 'Target'=>$res['target'], 'Phase'=>$res['phase']]));
}
print( json_encode($assignments));