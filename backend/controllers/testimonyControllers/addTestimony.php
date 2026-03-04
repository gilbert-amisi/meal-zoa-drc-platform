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

if (isset($_FILES['evidence']['name']) && isset($userId) && isset($type) && isset($comment) && isset($projectId) && isset($provinceId)) {
    $dbtestomony = new Testimony();
    move_uploaded_file($urlPiece,$filedestination);
    $dbtestomony->addTestimony($type, $comment, $area, $type_evidence, $evidence, $date, $projectId, $provinceId, $userId);
} else {
    $dbtestomony = new Testimony();
    $dbtestomony->addTestimonyWithoutEvidence($type, $comment, $area, $date, $projectId, $provinceId, $userId);
}
