<?php

include '../../models/database/connection.php';
include '../../models/projectManager/projectManager.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$userId = $_POST['userId'];
$managerId = $_POST['projectManagerId'];

if (isset($name) && isset($email) && isset($phone) && isset($manager)) {
    $dbManager = new ProjectManager();
    $dbManager->updateProjectManger($managerId, $name, $email, $phone, $userId);
}