<?php

include '../../models/database/connection.php';
include '../../models/result/result.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$resultId = $_GET['resultId'];

if (isset($resultId) ) {
    $dbResult = new Result();
    $dbResult->deleteResult($resultId);
}