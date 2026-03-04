<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$healthzones = array();
$provinceId = $_GET['provinceId'];

$data = MealConnection::connect()->query("SELECT hz.* FROM healthzone hz, province pro WHERE hz.province_id=pro.id AND pro.id='{$provinceId}' ORDER BY hz.name ASC");
while ($res=$data->fetch()) {
    $healthzones = array_merge($healthzones, array(['value'=>$res['name'], 'label'=>$res['name']]));
}
print(json_encode($healthzones));