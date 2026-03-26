<?php
require_once 'dbh.inc.php';
session_start();
if($_SERVER['REQUEST_METHOD']==='POST'){
 

    $biousername=$_POST['bioUsername'];
    try {
      
      $errors=[];
      require_once 'submitprofileUsername_model.inc.php';
      require_once 'submitprofileUsername_contr.inc.php';
      if(check_bioUsername_empty($biousername)){
        $errors['bioUsername-empty']=' Empty! Please insert username';
    }

    if($errors){
         $_SESSION['bioUsername-errors']=$errors;
         header('location: ../profilepage.php');
        die();
    }
    $profileId=$_SESSION['user_id'];
    $query='UPDATE site_users SET profile_name =:biousername WHERE id=:id';
    $stmt=$pdo->prepare($query);
    $stmt->bindParam(':biousername',$biousername);
    $stmt->bindParam(':id',$profileId);
    $stmt->execute();
    header('location: ../profilepage.php?bioupdated=sucessfully');


  } catch (PDOException $e) {
    echo 'connection failed'.$e->getMessage();
  }

}else{
    header('location: ../profilepage.php');
}