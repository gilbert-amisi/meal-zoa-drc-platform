<?php

include '../../models/database/connection.php';
include '../../models/indicator/indicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$name = $_POST['name'];
$type = $_POST['type'];
$target = $_POST['target'];
$indicatorId = $_POST['indicatorId'];
$comment = $_POST['comment'];
$datasource = $_POST['datasource'];
$purpose = $_POST['purpose'];

if (isset($name) && isset($type) && isset($target) && isset($datasource) && isset($comment)) {
    $dbIndicator = new Indicator();
    $dbIndicator -> updateIndicator($indicatorId, $name, $purpose, $type, $target, $comment, $datasource);
}