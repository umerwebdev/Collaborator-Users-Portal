<?php
if($_SERVER['REQUEST_METHOD']==='POST'){
    $currentPassword=$_POST['currentpassword'];
    $updatePassword=$_POST['updatePassword'];
    try {
        require_once 'dbh.inc.php';
        require_once 'updatepassword_model.inc.php';
        require_once 'updatepassword_contr.inc.php';
        require_once 'updatepassword_view.inc.php';
        $passupderrors=[];
        if(update_field_empty($currentPassword,$updatePassword)){
            $passupderrors['update-password-empty']='Please fill the required password field';
           
        };
        if(check_current_password( $pdo,$currentPassword)){
             $passupderrors['incorrect-pass']='Invalid password! Please enter the correct password';
        }
        if($passupderrors){
            session_start();
         $_SESSION['password-change']=$passupderrors;
         header('location: ../profilepage.php');
         exit();
        }
        $profileId=$_SESSION['user_id'];
        $query='UPDATE site_users SET password=:password WHERE id=:id;';
        $stmt=$pdo->prepare($query);
        $options=[
            'cost'=>12,
        ];
        $hashpassword=password_hash($updatePassword,PASSWORD_BCRYPT,$options);
        $stmt->bindParam(':password',$hashpassword);
        $stmt->bindParam(':id',$profileId);
        $stmt->execute();
        header('location: ../profilepage.php?passwordUpdate=success');
    } catch (PDOException $e) {
        echo 'conection failed'.$e->getMessage();
    }
}
else{
}
