<?php

include '../../models/database/connection.php';
include '../../models/performer/performer.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$performers = array();

$data = MealConnection::connect()->query("SELECT p.*, u.username,u.phone  FROM performer p, user u WHERE p.user_id = u.id");
while ($res=$data->fetch()) {
    $performers=array_merge($performers, array(['value'=>$res['id'], 'label'=>$res['name'], 'Type'=>$res['type'], 
                'Email'=>$res['email'], 'Username'=>$res['username'], 'Phone'=>$res['phone'], 'UserId'=>$res['user_id']]));
}
print(json_encode($performers));