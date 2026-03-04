<?php

include '../../models/database/connection.php';
include '../../models/program/program.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$code = $_POST['code'];
$title = $_POST['title'];
$description = $_POST['description'];
$start = $_POST['start'];
$end = $_POST['end'];
$donor = $_POST['donor'];
$programId = $_POST['programId'];

if(isset($code) && isset($title) && isset($description) && isset($start) && isset($end) && isset($donor) && isset($programId)) {
    $dbProgram = new Program();
    $dbProgram->updateProgram($programId, $code, $title, $description, $start, $end, $donor);
}