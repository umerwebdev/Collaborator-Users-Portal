<?php

function display_bio(){
 require_once 'dbh.inc.php';
    global $pdo;
    $profileId=$_SESSION['user_id'];
    $query='SELECT bio FROM site_users WHERE id=:id;';
    $stmt=$pdo->prepare($query);
    $stmt->bindParam(':id',$profileId);
    $stmt->execute();
    $results=$stmt->fetch(PDO::FETCH_ASSOC);
    $newbio=htmlspecialchars($results['bio']);
    echo  '<p>'.$newbio.'</p>';
}