<?php

include '../../models/database/connection.php';
include '../../models/product/product.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$results = array();
$resultId = $_GET['resultId'];

$data = MealConnection::connect()->query("SELECT pro.*, res.code AS resul FROM product AS pro, result AS res WHERE pro.result_id=res.id AND res.id='{$resultId}'");

while ($res = $data->fetch()) {
    $results = array_merge($results, array(['value'=>$res['id'], 'label'=>$res['code'], 'Name'=>$res['name'], 'Code'=>['resul']]));
}

print(json_encode($results));