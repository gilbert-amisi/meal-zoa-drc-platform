<?php

include '../../models/database/connection.php';
include '../../models/program/program.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$programId = $_GET['programId'];

if(isset($programId)) {
    $dbProgram = new Program();
    $dbProgram->deleteProgram($programId);
}