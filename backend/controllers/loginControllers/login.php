<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$table = array();
$data = MealConnection::connect()->prepare("SELECT * FROM user WHERE email=? AND password=? AND status='active'");
$data->execute([$_GET['email'], sha1($_GET['password'])]);

if ($res=$data->fetch()) {
    $table = array_merge($table, array(['message'=>1, 'idUser'=>$res['id'], 'nomUser'=>$res['username'],
                            'catUser'=>$res['type'], 'email'=>$res['email'], 'telephone'=>$res['phone'], 
                            'photoPro'=>'http://192.168.1.66/backendzoa/controllers/files/'.$res['photo']]));
} else {
    $table = array_merge($table, array(['message'=>0]));
}
print(json_encode($table));