<?php

include '../../models/database/connection.php';
include '../../models/testimony/testimony.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$type = $_POST['type'];
$comment = $_POST['comment'];
$area = $_POST['area'];
$userId = $_POST['userId'];
$provinceId = $_POST['provinceId'];
$type_evidence = $_POST['typeevidence'];
$date = date('Y-m-d');
$projectId = $_POST['projectId'];

$urlPiece = $_FILES['evidence']['tmp_name'];
$evidence = $_FILES['evidence']['name'];
$filedestination = '../files/'.$evidence;
$testimonyId = $_POST['testimonyId'];

if (isset($type) && isset($comment) && isset($projectId) && isset($testimonyId)) {
    $dbtestomony = new Testimony();
    move_uploaded_file($urlPiece,$filedestination);
    $dbtestomony->updateTestimony($testimonyId, $type, $comment, $area, $type_evidence, $evidence, $date, $projectId, $provinceId, $userId);
}
