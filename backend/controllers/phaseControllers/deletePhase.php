<?php

include '../../models/database/connection.php';
include '../../models/phase/phase.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$phaseId = $_GET['phaseId'];

if (isset($phaseId)) {
    $dbPhase = new Phase();
    $dbPhase->deletePhase($phaseId);
}