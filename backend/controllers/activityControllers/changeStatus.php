<?php

include '../../models/database/connection.php';
include '../../models/activity/activity.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$activityId = $_GET['activityId'];
$status = $_GET['status'];

if (isset($activityId)) {
    $dbactivity = new Activity();
    $dbactivity->chageStatusActivity($activityId, $status);
}