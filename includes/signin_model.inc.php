<?php
function get_user( object $pdo, string $username){

    $query = 'SELECT id,username,password FROM site_users WHERE  username=:username;';
    $stmt=$pdo->prepare($query);
    $stmt->bindparam(':username',$username);
    $stmt->execute();
    $results=$stmt->fetch(PDO::FETCH_ASSOC);
    return $results;
}