<?php

include '../../models/database/connection.php';
include '../../models/product/product.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$code = $_POST['code'];
$name = $_POST['name'];
$resultId = $_POST['resultId'];

if (isset($code) && isset($name) && isset($resultId)) {
    $dbProduct = new Product();
    $dbProduct->addProduct($code, $name, $resultId);
}