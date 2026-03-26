<?php
if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=$_POST['username'];
    $password=$_POST['password'];

    try {
        require_once 'dbh.inc.php';
        require_once 'signin_model.inc.php';
        require_once 'signin_contr.inc.php';
        $errors=[];

          if(input_fields_empty( $username , $password)){ 
            $errors['Input_Fields_Empty'] = 'Signin error, Please fill out all of the fields';
        };

        $results = get_user($pdo , $username);
        if(is_username_wrong($results, $username)){
            $errors['Username_incorrect']='Incorrect username';
        }
        if(!is_username_wrong($results, $username) && is_password_wrong($password , $results['password'])){
            $errors['Password_incorrect']='Incorrect Password';
        }
        if($errors){
            session_start();
            $_SESSION['login_fields_errors']=$errors;
            header('location: ../index.php');
            die;
        };
        session_start();
       
        $_SESSION['user_id']=$results['id'];
        $_SESSION['last_regeneration'] = time();
       
         header('location: ../dashboard.php');
         exit;
    } catch (PDOException $e) {
      die('query failed'. $e->getMessage());
    }
}
else{
    header('location: ../index.html');
}