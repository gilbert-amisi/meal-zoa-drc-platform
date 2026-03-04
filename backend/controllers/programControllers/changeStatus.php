<?php

include '../../models/database/connection.php';
include '../../models/program/program.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$status = $_GET['status'];
$programId = $_GET['programId'];

if(isset($status) && isset($programId)) {
    $dbProgram = new Program();
    $dbProgram->changeProgramStatus($programId, $status);
}