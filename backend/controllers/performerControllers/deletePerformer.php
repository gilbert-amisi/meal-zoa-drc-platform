<?php

include '../../models/database/connection.php';
include '../../models/performer/performer.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$performerId = $_GET['performerId'];

if (isset($performerId)) {
    $dbPerformer = new Performer();
    $dbPerformer -> deletePerformer($performerId);
}