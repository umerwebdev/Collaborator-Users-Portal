<?php

function display_bioUsername(){
 require_once 'dbh.inc.php';
    global $pdo;
    $profileId=$_SESSION['user_id'];
    $query='SELECT profile_name FROM site_users WHERE id=:id;';
    $stmt=$pdo->prepare($query);
    $stmt->bindParam(':id',$profileId);
    $stmt->execute();
    $results=$stmt->fetch(PDO::FETCH_ASSOC);
    $newbioUsername=htmlspecialchars($results['profile_name']);
    echo  '<p>'.$newbioUsername.'</p>';
}