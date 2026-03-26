<?php
include_once '../includes/dbh.inc.php';
session_start();
$profileid = $_SESSION['user_id'];
$updateCrudUserid = $_GET['id'];
echo $updateCrudUserid;
echo '<br>';
echo $profileid;
$errorsupdate = [];
include_once 'editcrudOperations_model.inc.php';
include_once '../Crud/editcrudOperations_view.inc.php';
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
   $errorsupdate['admin_remove'] = "you are an editor and trying to edit an Admin";
}
if ($errorsupdate) {
   $_SESSION['editor_remove'] = $errorsupdate;
   header('Location: ../dashboard.php');
   die();
}
$query = 'SELECT id,username,password,role FROM site_users WHERE id=:id;';
$stmt = $pdo->prepare($query);
$stmt->bindParam(':id', $updateCrudUserid);
$stmt->execute();
$results = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Document</title>
</head>
<body>
   <section>
    <div class="container">
      <div class="update-form-wrapper">
        <form action="editcrudOperations_model.inc.php" method="post">
          
          <input type="hidden" name="id" value="<?= htmlspecialchars($results['id']) ?>">
          <div>
            <label>Username</label>
            <input type="text" placeholder="Username" name="username" value="<?= htmlspecialchars($results['username']) ?>">
          </div>

          <div>
            <label>Role</label>
            <select name="role">
              <option value="editor" <?= $results['role'] === 'editor' ? 'selected' : '' ?>>Editor</option>
              <option value="user" <?= $results['role'] === 'user' ? 'selected' : '' ?>>User</option>
            </select>
          </div>

          <button type="submit">Submit</button>
        </form>
      </div>
    </div>
  </section>
  <?php
  if(isset($_GET['updation'])&&$_GET['updation']==='failed'){
   echo '<div>';
        echo '<p>Please fill all of the fields</p>';
        echo '<div>';
}
if(isset($_GET['updation'])&&$_GET['updation']==='success'){
    echo "<script>
        alert('User updated successfully! PLease Click OK!!');
        window.location.href = '../dashboard.php';
    </script>";
    exit;
}

?>

</body>
</html>

