<?php

include '../../models/database/connection.php';
include '../../models/user/user.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$users = array();

$data = MealConnection::connect()->query("SELECT * FROM user ORDER BY username");
// $resultat->getUserAll();
while($resultat=$data->fetch()){
    $users = array_merge($users, array(['value'=>$resultat['id'], 'label' =>$resultat['username'], 'Telephone' =>$resultat['phone'], 'Type' =>$resultat['type'], 'Status' =>$resultat['status'], 'Email'=>$resultat['email']]));
}
print(json_encode($users));


