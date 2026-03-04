<?php

include '../../models/database/connection.php';
include '../../models/assignment/assignment.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$assigmentId = $_GET['assignmentId'];

if (isset($assigmentId)) {
    $dbAssignment = new Assignment();
    $dbAssignment->deleteAssignment($assigmentId);
}