<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header('location: ../index.php');
}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $file=$_FILES['profileImage'];
    $fileName=$_FILES['profileImage']['name'];
    $fileTmpName=$_FILES['profileImage']['tmp_name'];
    $fileSize=$_FILES['profileImage']['size'];
    $fileError=$_FILES['profileImage']['error'];
    $fileType=$_FILES['profileImage']['type'];
    $filetxt = explode('.',$fileName);
    $fileActualExt=strtolower(end($filetxt));
    $allowed = array('jpg','jpeg','png');
    if(in_array($fileActualExt,$allowed)){
        if($fileError ===0){
            if($fileSize < 100000){
                $fileNamenew=uniqid('',true).'.'.$fileActualExt;
                $fileDestinaion='../Uploads/'.$fileNamenew;
                move_uploaded_file($fileTmpName,$fileDestinaion);
                $profileid = $_SESSION['user_id'];
               try {
                    require_once '../includes/dbh.inc.php';
                 $query = 'UPDATE site_users SET site_logo =:site_logo WHERE id = :id;';
                $stmt=$pdo->prepare($query);
                $stmt->bindParam(':site_logo',$fileDestinaion);
                $stmt->bindParam(':id',$profileid);
                $stmt->execute();
               } catch (PDOException $e) {
               echo 'updation failed '.$e->getMessage();
               }
                     header('location: ../profilepage.php?uplodesuccess');
            }else{
                 echo 'Your file is to Big';
            }
        }else{
           echo 'This file is not allowed';
        }

    }else{
       echo 'This file is not allowed';
    }




}else{
    header('location; ../index.php');
}
