<?php
function update_title($siteitle ,object $pdo,$profileid){
    $query='UPDATE site_users SET site_title=:site_title;';
    $stmt=$pdo->prepare($query);
    $stmt->bindParam(':site_title',$siteitle);
    $stmt->execute();
    header('location: ../templates/managesite/managesite.inc.php?title=added');
    die;
}
function display_site_title(object $pdo, $profileid){
    $query='SELECT site_title FROM site_users;';
    $stmt=$pdo->prepare($query);
    $stmt->execute();
    $result=$stmt->fetch(PDO::FETCH_ASSOC);
    $sitetitle = $result['site_title'];
    echo '<h3 >'.$sitetitle.'</h3>';
}