<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$donnees = array();
$donnees2 = array();
$entete = array();

$projectId = $_GET['projectId'];
$data=MealConnection::connect()->query("SELECT COUNT(DISTINCT ex.id) AS executedactivity, COUNT(DISTINCT ass.id) AS assignedactivity, ph.name
                                        FROM execution ex LEFT JOIN assignment ass ON ex.assignment_id=ass.id 
                                                                    LEFT JOIN phase ph ON ass.phase_id=ph.id
                                                                    LEFT JOIN project proj ON ph.project_id = proj.id
                                        WHERE proj.id = '{$projectId}'
                                        GROUP BY ph.name");
while($res = $data->fetch()){
    $entete = array_merge($entete, array($res['name']));
    $donnees = array_merge($donnees, array($res['assignedactivity']));
    $donnees2 = array_merge($donnees2, array($res['executedactivity']));
}
$series = array(
  [
    'name' => 'Activity assignments',
  'type' => 'column',
  'data' => $donnees
  ],
  [
    'name' => 'Implementation reports',
  'type' => 'column',
  'data' => $donnees2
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
      'text'=> 'Submission frequency',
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
