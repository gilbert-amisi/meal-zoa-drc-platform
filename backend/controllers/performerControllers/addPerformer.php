<?php

include '../../models/database/connection.php';
include '../../models/performer/performer.php';
include '../../models/user/user.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$name = $_POST['name'];
$type = $_POST['type'];
$username = $_POST['username'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$userId = null;

if (isset($name) && isset($type) && isset($username) && isset($email) && isset($phone)) {
    $dbUser = new User();
    $dbUser->addUser($username, $email, $phone, 'Focal point');
    $data = MealConnection::connect()->query("SELECT MAX(id) AS id FROM user");
    if ($res=$data->fetch()) {
        $userId = $res['id'];
        $dbPerformer = new Performer();
        $dbPerformer -> addPerformer($name, $type, $email, $userId);
    }
}