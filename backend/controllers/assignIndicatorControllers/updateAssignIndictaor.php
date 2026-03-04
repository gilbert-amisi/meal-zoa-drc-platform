<?php

include '../../models/database/connection.php';
include '../../models/assignindicator/assignindicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$performerId = $_POST['performerId'];
$provinceId = $_POST['provinceId'];
$areaType = $_POST['areatype'];
$area = $_POST['area'];
$start = $_POST['start'];
$end = $_POST['end'];
$instruction = $_POST['instruction'];
$target = $_POST['target'];
$assignId = $_POST['assignIndicatorId'];
$phaseId = $_POST['phaseId'];

if (isset($performerId) && isset($provinceId) && isset($start) && isset($end) && isset($instruction) && isset($target)) {
    $dbAssignIndicator = new Assignindicator();
    $dbAssignIndicator->updateAssignIndicator($assignId, $performerId, $provinceId, $phaseId, $areaType, $area, $start, $end, $instruction, $target);
}