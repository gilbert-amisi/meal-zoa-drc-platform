<?php

include '../../models/database/connection.php';
include '../../models/specificGoal/specificGoal.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$goalId = $_GET['specificGoalId'];

if (isset($goalId)) {
    $dbGoal = new SpecificGoal();
    $dbGoal->deleteSpecificGoal($goalId);
}