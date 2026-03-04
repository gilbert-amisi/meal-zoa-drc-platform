<?php

include '../../models/database/connection.php';
include '../../models/project/project.php';
include '../../models/PHPMailer-src/Config.php';
include '../../models/PHPMailer-src/Settings.php';
include '../../models/projectManager/projectManager.php';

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
$programId = $_POST['programId'];
$managerId = $_POST['managerId'];

if (isset($code) && isset($title) && isset($goal) && isset($description) && isset($start) && isset($end) && isset($sector) && isset($programId) && isset($managerId)) {
    $dbProject = new Project();
    $dbProject->addProject($code, $title, $goal, $description, $start, $end, $budget, $sector, $programId, $managerId);

    // Sending notification email

    $dbManager = new ProjectManager();
    $managers = $dbManager->getMailManager($managerId);
    foreach ($managers as $manager) {
        $mail -> addAddress($manager['email']);
    }

    $mail->isHTML(true);

    $mail->Subject = "MealZoa System Notification";

    $mail->Body = "
                <h4><strong>New Project to manage</strong></h4><hr>
                <p>Dear ZOA Project Manager, The project '{$title}' coded as ('{$code}') has just been created and placed under your management.</p>
                <p>To Get more details, please open <a href='https://mealzoa.com/'> mealzoa.com/</a> and use your credentials to login</p>
                <p>Kind regards!</p>
                <p><small>Powered by IES CONGO & DML</small>
                
            ";
    $mail->AltBody = 'MealZoa System Notification';

    if (!$mail->send()) {
        $reponse = 'Message could not be sent.';
        $reponse = 'Mailer Error: ' . $mail->ErrorInfo;
    } else {
        $reponse = 'Message has been sent';
        $reponse='success';
    }

}