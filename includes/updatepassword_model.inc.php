<?php
session_start();
function get_current_password($pdo ,$currentPassword){
    $profileId=$_SESSION['user_id'];
    $query='SELECT password FROM site_users WHERE id=:id;';
    $stmt=$pdo->prepare($query);
    $stmt->bindparam(':id',$profileId);
    $stmt->execute();
    $results=$stmt->fetch(PDO::FETCH_ASSOC);
    $storePssword=$results['password'];
    if(password_verify($currentPassword ,$storePssword)){
        return true;
    }else{
        return false;
        echo $currentPassword;
    }
}