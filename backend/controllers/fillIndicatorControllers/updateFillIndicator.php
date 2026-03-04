<?php

include '../../models/database/connection.php';
include '../../models/fillIndicator/fillIndicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$value = $_POST['value'];
$datasource = $_POST['datasource'];
$date = date('Y-m-d');
$comment = $_POST['comment'];
$fillIndicatorId = $_POST['fillId'];

$urlPiece = $_FILES['evidence']['tmp_name'];
$evidence = $_FILES['evidence']['name'];
$filedestination = '../files/'.$evidence;

if (isset($_FILES['evidence']['name'])) {
    $dbFill = new FillIndicator();
    move_uploaded_file($urlPiece,$filedestination);
    $dbFill -> updateFillIndicator($fillIndicatorId, $value, $datasource, $date, $comment, $evidence);
} else {
    $dbFill = new FillIndicator();
    $dbFill -> updateFillIndicatorWithoutEvidence($fillIndicatorId, $value, $datasource, $date, $comment);
}