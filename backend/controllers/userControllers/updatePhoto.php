<?php

include '../../models/database/connection.php';
include '../../models/user/user.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$photo = $_POST['photo'];
$userId = $_POST['id'];

if (isset($photo) && isset($userId)) {
    $dbUser = new User();
    $dbUser->updatePicture($photo, $userId);
}