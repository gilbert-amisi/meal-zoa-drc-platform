<?php

include '../../models/database/connection.php';
include '../../models/indicator/indicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$name = $_POST['name'];
$type = $_POST['type'];
$target = $_POST['target'];
$comment = $_POST['comment'];
$datasource = $_POST['datasource'];
$resultId = $_POST['resultId'];
$productId = $_POST['productId'];
$purpose = $_POST['purpose'];
$specificgoalId = $_POST['goalId'];
$parameter = $_POST['parameter'];

if (isset($name) && isset($type) && isset($target) && isset($datasource) && isset($comment)) {
    $dbIndicator = new Indicator();
    if ($parameter == 'Product') {
        $dbIndicator -> addIndicatorProduct($name, $purpose, $type, $target, $comment, $datasource, $productId);
    } elseif ($parameter == 'Result') {
        $dbIndicator -> addIndicatorResult($name, $purpose, $type, $target, $comment, $datasource, $resultId);
    } elseif ($parameter == 'Specific objective') {
        $dbIndicator -> addIndicatorSpecificgoal($name, $purpose, $type, $target, $comment, $datasource, $specificgoalId);
    }
}