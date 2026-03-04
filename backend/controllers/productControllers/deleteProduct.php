<?php

include '../../models/database/connection.php';
include '../../models/product/product.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$productId = $_GET['productId'];

if (isset($productId)) {
    $dbProduct = new Product();
    $dbProduct->deleteProduct($productId);
}