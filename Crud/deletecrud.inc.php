<?php
include_once '../includes/dbh.inc.php';
session_start();
$profileid = $_SESSION['user_id'];
$updateCrudUserid = $_GET['id'];
echo $updateCrudUserid;
echo '<br>';
echo $profileid;
$errorsupdate = [];
// include_once 'editcrudOperations_model.inc.php';
include_once '../Crud/deletecrud_view.inc.php';
$query = 'SELECT role FROM site_users WHERE id=:id;';
$stmt = $pdo->prepare($query);
$stmt->bindParam(':id', $profileid);
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);
$currentrole = $result['role'];
echo $currentrole;
$query = 'SELECT role FROM site_users WHERE id=:id;';
$stmt = $pdo->prepare($query);
$stmt->bindParam(':id', $updateCrudUserid);
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);
$updateCruduser = $result['role'];
echo $updateCruduser;
if ($currentrole === 'editor' && $updateCruduser === 'admin') {
   $errorsupdate['admin_remove'] = "you are an editor and trying to remove an Admin";
}
if ($errorsupdate) {
   $_SESSION['editor_remove_admin'] = $errorsupdate;
   header('Location: ../dashboard.php');
   die();
}
$query='DELETE FROM site_users WHERE id=:id;';
$stmt=$pdo->prepare($query);
$stmt->bindParam(':id',$updateCrudUserid);
$stmt->execute();
 echo "<script>
        alert('User Dleted successfully! PLease Click OK!!');
        window.location.href = '../dashboard.php';
    </script>";