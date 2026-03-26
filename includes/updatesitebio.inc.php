<?php
 session_start();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $sitebio=$_POST['site_bio'];
    try {
        $profileid=$_SESSION['user_id'];
       include_once 'dbh.inc.php';
       include_once 'updatesitebio_model.inc.php';
       include_once 'updatesitebio_contr.inc.php';
       $errors=[];
       if(site_bio_empty($sitebio)){
        $errors['empty_site_bio']='Please insert a bio';
       }
       if($errors){
       $_SESSION['site_bio_errors']=$errors;
       header('location: ../templates/managesite/managesite.inc.php');
       die();
       }
       update_bio($sitebio ,$pdo ,$profileid);
      
    } catch (PDOException $e) {
        echo 'connection failed'.$e->getMessage();
    }
}else{
    header('location: ../templates/managesite/managesite.inc.php');
}
