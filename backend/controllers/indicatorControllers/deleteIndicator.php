<?php

include '../../models/database/connection.php';
include '../../models/indicator/indicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicatorId = $_GET['indicatorId'];

if (isset($indicatorId)) {
    $dbIndicator = new Indicator();
    $dbIndicator -> deleteIndicator($indicatorId);
}