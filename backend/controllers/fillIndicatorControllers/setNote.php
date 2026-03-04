<?php

include '../../models/database/connection.php';
include '../../models/fillIndicator/fillIndicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$note = $_GET['note'];
$fillId = $_GET['fillId'];

if (isset($note) && isset($fillId)) {
    $dbfill = new FillIndicator();
    $dbfill->updateNote($note, $fillId);
}