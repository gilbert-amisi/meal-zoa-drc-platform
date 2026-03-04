<?php

include '../../models/database/connection.php';
include '../../models/specificGoal/specificGoal.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$code = $_POST['code'];
$name = $_POST['name'];
$projectId = $_POST['projectId'];

if (isset($code) && isset($name) && isset($projectId)) {
    $dbGoal = new SpecificGoal();
    $dbGoal->addSpecificGoal($code, $name, $projectId);
}