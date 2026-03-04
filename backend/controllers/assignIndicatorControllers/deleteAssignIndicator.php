<?php

include '../../models/database/connection.php';
include '../../models/assignindicator/assignindicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$assignId = $_GET['assignIndicatorId'];

if (isset($assignId) ) {
    $dbAssignIndicator = new Assignindicator();
    $dbAssignIndicator->deleteAssignIndicator($assignId);
}