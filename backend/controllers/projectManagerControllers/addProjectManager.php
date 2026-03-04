<?php

include '../../models/database/connection.php';
include '../../models/projectManager/projectManager.php';
include '../../models/user/user.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$userId = null;

if (isset($name) && isset($email) && isset($phone)) {
    $dbUser = new User();
    $dbUser->addUser($name, sha1($email), $phone, 'Project Manager');
    $data = MealConnection::connect()->query("SELECT MAX(id) AS id FROM user");
    if ($res = $data->fetch()) {
        $userId = $res['id'];
        $dbManager = new ProjectManager();
        $dbManager->addProjectManger($name, $email, $phone, $userId);
    }
}