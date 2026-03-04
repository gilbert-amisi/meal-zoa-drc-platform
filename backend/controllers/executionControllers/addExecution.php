<?php

include '../../models/database/connection.php';
include '../../models/execution/execution.php';
include '../../models/PHPMailer-src/Config.php';
include '../../models/PHPMailer-src/Settings.php';
include '../../models/user/user.php';
include '../../models/assignment/assignment.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$date = $_POST['date'];
$submission = date('Y-m-d');
$cost = $_POST['cost'];
$reference = $_POST['reference'];
$comment = $_POST['comment'];
$assignmentId = $_POST['assignmentId'];

$urlPiece = $_FILES['evidence']['tmp_name'];
$evidence = $_FILES['evidence']['name'];
$filedestination = '../files/'.$evidence;

if (isset($_FILES['evidence']['name']) && isset($date) && isset($cost) && isset($assignmentId)) {
    $dbexecution = new Execution();
    move_uploaded_file($urlPiece,$filedestination);
    $dbexecution->addExecution($date, $submission, $cost, $reference, $comment, $evidence, $assignmentId);

    // Sending email notification to program manager

    $dbUser = new User();
    $users = $dbUser->getMailProgramManager();
    foreach ($users as $user) {
        $mail -> addAddress($user['email']);
    }

    $mail->isHTML(true);

    $mail->Subject = "MealZoa System Notification";

    $mail->Body = "
                <h4><strong>New execution from performer</strong></h4><hr>
                <p>Dear Program Manager, you have new execution submited on '{$submission}' and executed on '{$data}'.</p>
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

    // Sending email notification to project manager
    $dbAssignment = new Assignment();
    $managers = $dbAssignment->getEmailProjectManager($assignmentId);
    foreach ($managers as $manager) {
        $mail -> addAddress($manager['email']);
    }

    $mail->isHTML(true);

    $mail->Subject = "MealZoa System Notification";

    $mail->Body = "
                <h4><strong>New execution from performer</strong></h4><hr>
                <p>Dear Project Manager, you have new execution submited on '{$submission}' and executed on '{$data}'.</p>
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

} else {
    $dbexecution = new Execution();
    $dbexecution->addExecutionWithoutEvidence($date, $submission, $cost, $reference, $comment, $assignmentId);

    // Sending email notification to program manager

    $dbUser = new User();
    $users = $dbUser->getMailProgramManager();
    foreach ($users as $user) {
        $mail -> addAddress($user['email']);
    }

    $mail->isHTML(true);

    $mail->Subject = "MealZoa System Notification";

    $mail->Body = "
                <h4><strong>New execution from performer</strong></h4><hr>
                <p>Dear Program Manager, you have new execution submited on '{$submission}' and executed on '{$data}'.</p>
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

    // Sending email notification to project manager
    $dbAssignment = new Assignment();
    $managers = $dbAssignment->getEmailProjectManager($assignmentId);
    foreach ($managers as $manager) {
        $mail -> addAddress($manager['email']);
    }

    $mail->isHTML(true);

    $mail->Subject = "MealZoa System Notification";

    $mail->Body = "
                <h4><strong>New execution from performer</strong></h4><hr>
                <p>Dear Project Manager, you have new execution submited on '{$submission}' and executed on '{$data}'.</p>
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
