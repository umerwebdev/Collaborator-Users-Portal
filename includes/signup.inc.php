<?php

if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    try {
        require_once 'dbh.inc.php';
        require_once 'signup_model.inc.php';
        require_once 'signup_contr.inc.php';
        $errors=[];

        if(input_fields_empty( $username , $email, $password)){ 
            $errors['Input_Fields_Empty'] = 'Please fill out all of the fields';
        };
        if(username_invalid($username)){
               $errors['username_valid'] = 'Please enter a valid username';
        }
        if(email_valid($email)){
               $errors['Email_valid'] = 'Please enter a valid email';
        }
        if(username_taken($pdo,$username)){
            $errors['Username_taken'] = 'This username is already taken';
        }

        if(email_already_taken($pdo , $email)){
             $errors['Email_taken'] = 'This email is already taken';
        }

        if($errors){
            session_start();
            $_SESSION['login_fields_errors']=$errors;
            header('location: ../index.php');
            die;
        };

        user_signup($pdo , $username ,$email , $password);
        header('location: ../index.php?signup=success');
       exit;

    } catch (PDOException $e) {
      die('query failed'. $e->getMessage());
    }
}else{
    header('location: ../index.php');
}