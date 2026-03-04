<?php

include '../../models/database/connection.php';
include '../../models/execution/execution.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$date = $_POST['date'];
$submission = date('Y-m-d');
$cost = $_POST['cost'];
$reference = $_POST['reference'];
$comment = $_POST['comment'];
$executionId = $_POST['executionId'];

$urlPiece = $_FILES['evidence']['tmp_name'];
$evidence = $_FILES['evidence']['name'];
$filedestination = '../files/'.$evidence;

if (isset($_FILES['evidence']['name']) && isset($date) && isset($cost)) {
    $dbexecution = new Execution();
    move_uploaded_file($urlPiece, $filedestination);
    $dbexecution->updateExecution($executionId, $date, $submission, $cost, $reference, $comment, $evidence);
} else {
    $dbexecution = new Execution();
    $dbexecution->updateExecutionWithoutEvidence($executionId, $date, $submission, $cost, $reference, $comment);
}