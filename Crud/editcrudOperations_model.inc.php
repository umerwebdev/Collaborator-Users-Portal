<?php
include_once '../includes/dbh.inc.php';
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentupdationid=$_POST['id'];
        $updatedusername = $_POST['username'];
        $updatedrole = $_POST['role'];        
        if(empty($updatedusername)||empty($updatedrole)){
            header("Location: editcrud.inc.php?updation=failed&id=" . urlencode($currentupdationid));
exit();
            die();
        }
        $query = 'UPDATE site_users SET username=:username, role=:role WHERE id=:id';
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $currentupdationid);
        $stmt->bindParam(':username', $updatedusername);
        $stmt->bindParam(':role', $updatedrole);
        $stmt->execute();
        echo $updateCrudUserid;
        header('location: editcrud.inc.php?updation=success&id=' . urlencode($currentupdationid));
        die();
    }
    // else{
    //     header('location: editcrud.inc.php');
    // }