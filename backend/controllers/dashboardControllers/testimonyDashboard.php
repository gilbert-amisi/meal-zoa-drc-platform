<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$donnees = array();
$entete = array();

$projectId = $_GET['projectId'];
$req=MealConnection::connect()->query("SELECT COUNT(id) AS nombre, type
                    FROM testimony
                    WHERE project_id = '{$projectId}'
                    GROUP BY `type`");
while($resultat = $req->fetch()){
    $entete = array_merge($entete, array($resultat['type']));
    $donnees = array_merge($donnees, array($resultat['nombre']));
}
$series = array(
  [
    'name' => 'Testimonials',
  'type' => 'column',
  'data' => $donnees
  ]
);
$chartOptions = array(
  'colors' => array('#cf7267', '#739975', '#bcb4e0'),
  'animations' => array(
    'enabled' => true,
    'easing' => 'easeinout',
    'speed' => 1000
  ),
  'grid' => array(
    'show' => true,
    'strokeDashArray' => 0,
    'xaxis' => array(
      'lines' => array(
        'show' => true
      )
    )
  ),
  'fill' => array(
    'type' => 'gradient',
    'gradient' => array(
      'shade'=> 'dark',
      'type'=> 'vertical',
      'shadeIntensity'=> 0.5,
      'inverseColors'=> false,
      'opacityFrom'=> 1,
      'opacityTo'=> 0.8,
      'stops'=> array (0, 100)
    )
  ),
  'dataLabels'=> array(
    'enabled'=> false
  ),
  'stroke'=> array (
    'width'=> 0
),
  'xaxis'=> array (
    'categories'=>$entete,
    'labels'=> array (
      'style'=> array (
        'colors'=> '#000043'
      )
    )
  ),
  'yaxis'=>array (
    'title'=> array(
      'text'=> 'Number of testimonies',
      'style'=> array(
        'color'=> '#000043'
    )
  ),
    'labels'=> array (
      'style'=> array (
        'colors'=> '#000043'
      )
    )
  )
      );
$dataS2 = array([
  'chartOptions'=>$chartOptions,
  'series' => $series
]);
print(json_encode($dataS2));
