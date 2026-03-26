<?php
include_once '../includes/dbh.inc.php';
include_once '../includes/configSessions.inc.php';
if(!isset($_SESSION['user_id'])){
    header('locaion: ../dashboard.php');
    die();
}

$profileid=$_SESSION['user_id'];

function display_crud_update_form(object $pdo, $updateCrudUserid,$profileid){
}

