<?php

function editor_add_user(object $pdo ,string  $username ,string $email ,string $password ,string $role){
            
    $query='INSERT INTO site_users(username , email , password,role) VALUES(:username ,:email,:password,:role);';
    $stmt=$pdo->prepare($query);
    $options=[
        'cost'=>12,
    ];
    $hashpassword=password_hash($password,PASSWORD_BCRYPT,$options);
    $stmt->bindParam(':username',$username);
    $stmt->bindParam(':email',$email);
    $stmt->bindParam(':password',$hashpassword);
    $stmt->bindParam(':role',$role);
    $stmt->execute();
    $stmt=null;
    $pdo=null;
     header('location: adduser.inc.php?user=added');
     exit;
        }

function editor_adduser_get_username(object $pdo,  string $username){
    $query ='SELECT username FROM site_users  where username=:username;';
    $stmt=$pdo->prepare($query);
    $stmt->bindParam(':username',$username);
    $stmt->execute();
    $results=$stmt->fetch(PDO::FETCH_ASSOC);
    return $results;
}
function  editor_adduser_get_email(object $pdo,  string $email){
    $query ='SELECT email FROM site_users  where email=:email;';
    $stmt=$pdo->prepare($query);
    $stmt->bindParam(':email',$email);
    $stmt->execute();
    $results=$stmt->fetch(PDO::FETCH_ASSOC);
    return $results;
}