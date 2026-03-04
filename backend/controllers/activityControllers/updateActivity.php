<?php

include '../../models/database/connection.php';
include '../../models/activity/activity.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$code = $_POST['code'];
$name = $_POST['name'];
$start = $_POST['start'];
$end = $_POST['end'];
$budget = $_POST['budget'];
$activityId = $_POST['activityId'];

if (isset($code) && isset($name) && isset($start) && isset($end) && isset($budget) && isset($activityId)) {
    $dbActivity = new Activity();
    $dbActivity->updateActivity($activityId, $code, $name, $start, $end, $budget);
}