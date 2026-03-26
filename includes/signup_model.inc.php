<?php

function user_signup(object $pdo ,string  $username ,string $email ,string $password){
            
    $query='INSERT INTO site_users(username , email , password) VALUES(:username ,:email,:password);';
    $stmt=$pdo->prepare($query);
    $options=[
        'cost'=>12,
    ];
    $hashpassword=password_hash($password,PASSWORD_BCRYPT,$options);
    $stmt->bindParam(':username',$username);
    $stmt->bindParam(':email',$email);
    $stmt->bindParam(':password',$hashpassword);
    $stmt->execute();
    $stmt=null;
    $pdo=null;

     header('location: ../dasboard.php');
        }


function get_username(object $pdo,  string $username){
    $query ='SELECT username FROM site_users  where username=:username;';
    $stmt=$pdo->prepare($query);
    $stmt->bindParam(':username',$username);
    $stmt->execute();
    $results=$stmt->fetch(PDO::FETCH_ASSOC);
    return $results;
}
function get_email(object $pdo,  string $email){
    $query ='SELECT email FROM site_users  where email=:email;';
    $stmt=$pdo->prepare($query);
    $stmt->bindParam(':email',$email);
    $stmt->execute();
    $results=$stmt->fetch(PDO::FETCH_ASSOC);
    return $results;
}