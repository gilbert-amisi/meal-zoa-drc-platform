<?php

include '../../models/database/connection.php';
include '../../models/project/project.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$code = $_POST['code'];
$title = $_POST['title'];
$goal = $_POST['goal'];
$description = $_POST['description'];
$start = $_POST['start'];
$end = $_POST['end'];
$budget = $_POST['budget'];
$sector = $_POST['sector'];
$projectId = $_POST['projectId'];
$managerId = $_POST['managerId'];

if (isset($title) && isset($goal) && isset($description) && isset($start) && isset($end) && isset($sector) && isset($projectId) && isset($managerId)) {
    $dbProject = new Project();
    $dbProject->updateProject($projectId, $code, $title, $goal, $description, $start, $end, $budget, $sector, $managerId);
}