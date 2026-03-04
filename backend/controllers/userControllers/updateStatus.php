<?php

include '../../models/database/connection.php';
include '../../models/user/user.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$status = $_GET['status'];
$userId = $_GET['userId'];

if (isset($status) && isset($userId)) {
    $dbUser = new User();
    $dbUser->updateStatus($status, $userId);
}