<?php

include '../../models/database/connection.php';
include '../../models/projectManager/projectManager.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$managerId = $_GET['projectManagerId'];

if (isset($manager)) {
    $dbManager = new ProjectManager();
    $dbManager->deleteProjectManger($managerId);
}