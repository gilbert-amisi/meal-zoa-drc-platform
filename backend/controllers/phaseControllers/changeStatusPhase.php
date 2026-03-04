<?php

include '../../models/database/connection.php';
include '../../models/phase/phase.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$status = $_GET['status'];
$phaseId = $_GET['phaseId'];

if (isset($status) && isset($phaseId)) {
    $dbPhase = new Phase();
    $dbPhase->chagePhaseStatus($phaseId, $status);
}