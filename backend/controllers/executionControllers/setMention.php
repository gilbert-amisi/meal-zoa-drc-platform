<?php

include '../../models/database/connection.php';
include '../../models/execution/execution.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$mention = $_GET['mention'];
$executionId = $_GET['executionId'];

if (isset($mention) && isset($executionId)) {
    $dbexecution = new Execution();
    $dbexecution->updateMention($mention, $executionId);
}