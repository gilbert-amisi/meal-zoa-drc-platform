<?php

include '../../models/database/connection.php';
include '../../models/testimony/testimony.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$testimonyId = $_GET['testimonyId'];

if (isset($testimonyId)) {
    $dbtestomony = new Testimony();
    $dbtestomony->deleteTestimony($testimonyId);
}
