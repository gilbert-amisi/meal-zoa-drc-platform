<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$donnees = array();
$donnees2 = array();
$entete = array();

$projectId = $_GET['projectId'];
$data=MealConnection::connect()->query("SELECT SUM(ex.cost) AS costofactivity, SUM(DISTINCT ass.budget) AS assignedbudget, ph.name
                                        FROM execution ex, assignment ass, phase ph, project proj 
                                        WHERE ex.assignment_id=ass.id AND ass.phase_id = ph.id AND ph.project_id = proj.id 
                                            AND proj.id='{$projectId}'
                                        GROUP BY ass.id");
while($res = $data->fetch()){
    $entete = array_merge($entete, array($res['name']));
    $donnees = array_merge($donnees, array($res['costofactivity']));
    $donnees2 = array_merge($donnees2, array($res['assignedbudget']));
}
$series = array(
  [
    'name' => 'Assigned budget',
  'type' => 'column',
  'data' => $donnees2
  ],
  [
    'name' => 'Consumed budget',
  'type' => 'column',
  'data' => $donnees
  ]
);
$chartOptions = array(
  'colors' => array('#51a1ad', '#780778', '#bcb4e0'),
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
  'chart' => array(
    'type' => 'line'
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
    'enabled'=> true,
    'enabledOnSeries'=> [1]
  ),
  'stroke'=> array (
    'width'=> [0, 4]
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
      'text'=> 'Budget in USD',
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
