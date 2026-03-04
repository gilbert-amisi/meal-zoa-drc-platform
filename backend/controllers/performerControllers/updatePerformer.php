<?php

include '../../models/database/connection.php';
include '../../models/performer/performer.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$name = $_POST['name'];
$performerId = $_POST['performerId'];
$type = $_POST['type'];
$userId = $_POST['userId'];
$email = $_POST['email'];

$phone = $_POST['phone'];
$username = $_POST['username'];

if (isset($name) && isset($performerId) && isset($type) && isset($userId)) {
    $dbPerformer = new Performer();
    $dbPerformer -> updatePerformer($performerId, $name, $type, $email, $userId);
    $query = MealConnection::connect()->prepare("UPDATE user SET username = ?, email=?, phone=? WHERE id =?");
    $query->execute([$username, $email, $phone, $userId]);
}