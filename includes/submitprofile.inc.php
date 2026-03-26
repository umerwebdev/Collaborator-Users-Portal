<?php
require_once 'dbh.inc.php';
session_start();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $porfileBio=$_POST['bio'];
    try {
      $errors=[];
      require_once 'submitprofile_model.inc.php';
      require_once 'submitprofile_contr.inc.php';
      if(check_bio_empty($porfileBio)){
        $errors['bio-empty']=' Empty! Please insert bio';
    }

    if($errors){
         $_SESSION['bio-errors']=$errors;
         header('location: ../profilepage.php');
        die();
    }
    $profileId=$_SESSION['user_id'];
    $query='UPDATE site_users SET bio=:bio WHERE id=:id';
    $stmt=$pdo->prepare($query);
    $stmt->bindParam(':bio',$porfileBio);
    $stmt->bindParam(':id',$profileId);
    $stmt->execute();
    header('location: ../profilepage.php?bioupdated=sucessfully');


  } catch (PDOException $e) {
    echo 'connection failed'.$e->getMessage();
  }

}else{
    header('location: ../profilepage.php');
}