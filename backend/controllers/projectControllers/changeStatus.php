<?php

include '../../models/database/connection.php';
include '../../models/project/project.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$projectId = $_GET['projectId'];
$status = $_GET['status'];

if (isset($projectId)) {
    $dbProject = new Project();
    $dbProject->chageStatusProject($projectId, $status);
}