<?php

include '../../models/database/connection.php';
include '../../models/user/user.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$name = $_POST['username'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$type = $_POST['type'];

if (isset($name) && isset($email) && isset($phone) && isset($type)) {
    $dbUser = new User();
    $dbUser->addUser($name, $email, $phone, $type);
}