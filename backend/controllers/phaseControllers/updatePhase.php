<?php

include '../../models/database/connection.php';
include '../../models/phase/phase.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$name = $_POST['name'];
$start = $_POST['start'];
$end = $_POST['end'];
$phaseId = $_POST['phaseId'];

if (isset($name) && isset($start) && isset($end) && isset($phaseId)) {
    $dbPhase = new Phase();
    $dbPhase->updatePhase($phaseId, $name, $start, $end);
}