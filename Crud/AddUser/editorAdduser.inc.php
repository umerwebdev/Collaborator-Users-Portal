<?php
if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $role=$_POST['role'];
    // $profileid = $_SESSION['user_id'];
     try {
        include_once '../../includes/dbh.inc.php';
       require_once 'editorAdduser_model.inc.php';
       require_once 'editorAdduser_contr.inc.php';
        $errors=[];
        if(editor_adduser_input_fields_empty( $username , $email, $password)){ 
            $errors['Input_Fields_Empty'] = 'Please fill out all of the fields';
        };
        if(adduser_username_invalid($username)){
               $errors['username_valid'] = 'Please enter a valid username';
        }
        if( adduser_email_valid($email)){
               $errors['Email_valid'] = 'Please enter a valid email';
        }
       

        if(adduser_username_taken($pdo,$username)){
            $errors['Username_taken'] = 'This username is already taken';
        }
        if(adduser_email_already_taken($pdo , $email)){
             $errors['Email_taken'] = 'This email is already taken';
        }

        if($errors){
            session_start();
            $_SESSION['adduser_errors']=$errors;
            header('location: adduser.inc.php');
            die();
        };
        editor_add_user($pdo , $username ,$email , $password,$role);
        header('location: adduser.inc.php');

        die;
    } catch (PDOException $e) {
      die('query failed'. $e->getMessage());
    }
}else{

    header('location: adduser.inc.php');
}