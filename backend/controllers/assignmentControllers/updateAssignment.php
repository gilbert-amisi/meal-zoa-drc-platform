<?php

include '../../models/database/connection.php';
include '../../models/assignment/assignment.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$performerId = $_POST['performerId'];
$provinceId = $_POST['provinceId'];
$phaseId = $_POST['phaseId'];
$areaType = $_POST['areatype'];
$area = $_POST['area'];
$start = $_POST['start'];
$end = $_POST['end'];
$instruction = $_POST['instruction'];
$budget = $_POST['budget'];
$assigmentId = $_POST['assignmentId'];

if (isset($start) && isset($end) && isset($instruction) && isset($budget) && isset($assigmentId)) {
    $dbAssignment = new Assignment();
    $dbAssignment->updateAssignment($assigmentId, $performerId, $provinceId, $phaseId, $areaType, $area, $start, $end, $instruction, $budget);
}