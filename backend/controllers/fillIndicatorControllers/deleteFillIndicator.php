<?php

include '../../models/database/connection.php';
include '../../models/fillIndicator/fillIndicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$fillIndicator = $_GET['fillId'];

if (isset($fillIndicator)) {
    $dbFill = new FillIndicator();
    $dbFill -> deleteFillIndicator($fillIndicatorId);
}