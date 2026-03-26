<?php
 session_start();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $siteitle=$_POST['sitetitle'];
    try {
        $profileid=$_SESSION['user_id'];
       include_once 'dbh.inc.php';
       include_once 'updatetitle_model.inc.php';
       include_once 'updatetitle_contr.inc.php';
       $errors=[];
       if(site_title_empty($siteitle)){
        $errors['empty_site_title']='Please insert a site title';
       }
       if($errors){
       $_SESSION['site_title_errors']=$errors;
       header('location: ../templates/managesite/managesite.inc.php');
       die();
       }
       update_title($siteitle ,$pdo ,$profileid);
      
    } catch (PDOException $e) {
        echo 'connection failed'.$e->getMessage();
    }
}else{
    header('location: ../templates/managesite/managesite.inc.php');
}
