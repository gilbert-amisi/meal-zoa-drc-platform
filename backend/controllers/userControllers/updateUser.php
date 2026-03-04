<?php

include '../../models/database/connection.php';
include '../../models/user/user.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$name = $_POST['username'];
$email = $_POST['email'];
$pw = $_POST['password'];
$phone = $_POST['phone'];
$userId = $_POST['userId'];

$urlPiece = $_FILES['photo']['tmp_name'];
$photo = $_FILES['photo']['name'];
$filedestination = '../files/'.$photo;

$dbUser = new User();

if ($pw == '' && isset($_FILES['photo']['name'])) 
{
    move_uploaded_file($urlPiece,$filedestination);
    $dbUser->updateUserWithoutPassword($name, $email, $phone, $photo, $userId);
}
elseif ($photo == '') 
{
    $dbUser->updateUserWithoutPhoto($name, $email, sha1($pw), $phone, $userId);
}
elseif ($pw == '' && $photo == '') 
{
    $dbUser->updateUserWithoutPhotoAndPassword($name, $email, $phone, $userId);
}
else {
    move_uploaded_file($urlPiece,$filedestination);
    $dbUser->updateUser($name, $email, sha1($pw), $phone, $photo, $userId);
}