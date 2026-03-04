<?php

include '../../models/database/connection.php';
include '../../models/product/product.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$code = $_POST['code'];
$name = $_POST['name'];
$productId = $_POST['productId'];

if (isset($code) && isset($name) && isset($productId)) {
    $dbProduct = new Product();
    $dbProduct->updateProduct($productId, $code, $name);
}