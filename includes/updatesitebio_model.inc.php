<?php
function update_bio($sitebio ,object $pdo,$profileid){
    $query='UPDATE site_users SET site_discription=:site_discription;';
    $stmt=$pdo->prepare($query);
    $stmt->bindParam(':site_discription',$sitebio);
    $stmt->execute();
    header('location: ../templates/managesite/managesite.inc.php?bio=added');
    die;
}
function display_site_bio(object $pdo, $profileid){
    $query='SELECT site_discription FROM site_users;';
    $stmt=$pdo->prepare($query);
    $stmt->execute();
    $result=$stmt->fetch(PDO::FETCH_ASSOC);
    $sitebio = $result['site_discription'];
    echo '<p>'.$sitebio.'</p>';
}