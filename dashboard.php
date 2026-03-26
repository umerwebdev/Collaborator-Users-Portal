<?php
include_once 'includes/configSessions.inc.php';
if(!isset($_SESSION['user_id'])){
    header('Location: /FinalPhpProject/index.php');
    exit;
}
include_once 'includes/dbh.inc.php';
// include_once 'Crud/editcrud.inc.php';
include_once 'Crud/editcrudOperations_view.inc.php';
include_once 'Crud/deletecrud_view.inc.php';
require_once './includes/updatetitle_model.inc.php';
require_once './includes/updatesitebio_model.inc.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    include 'templates/header.php';
    ?>
    <section class="website-bio">
        <div class="container">
            <div class="website-bio-wrapper">
                <?php
                display_site_title( $pdo, $profileid);
                display_site_bio( $pdo, $profileid);
                ?>
            </div>
        </div>
    </section>
    <section class='display-crud'>
        <div class="container">
            <div class="crud-wrapper">
                
              <?php
             $profileid = $_SESSION['user_id'];
// echo $profileid;
function display_crud(object $pdo, string $profileid){
    $query = 'SELECT role FROM site_users WHERE id = :id;';
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id', $profileid);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $role = $user['role'];
    
    if ($role == 'admin' || $role == 'editor') {
        
        $query = 'SELECT * FROM site_users;';
        $stmt = $pdo->prepare($query);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo '<table class="simple_crud_table">
<tr>
<th>Id</th>
<th>Name</th>
<th>Email</th>
<th>Password</th>
<th>Created_at</th>
<th>Role</th>
<th>Actions</th>
</tr>';

foreach ($results as $result) {
    echo "<tr>
    <td>{$result['id']}</td>
    <td>{$result['username']}</td>
    <td>{$result['email']}</td>
    <td>*********</td>
    <td>{$result['created_at']}</td>
    <td>{$result['role']}</td>
    <td>
    <a href='Crud/editcrud.inc.php?id={$result['id']}'>Edit
    </a>
    <a href='Crud/deletecrud.inc.php?id={$result['id']}'>Delete</a>
    </td>
    </tr>";
}
echo '</table>';
} else if($role === 'user'){
    
    $query = 'SELECT * FROM site_users';
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo '<table class="simple_crud_table">
    <tr>
    <th>Id</th>
    <th>Name</th>
    <th>Email</th>
    <th>Password</th>
    <th>Created_at</th>
    <th>Role</th>
    </tr>';
    
    foreach ($results as $result) {
        echo "<tr>
        <td>{$result['id']}</td>
        <td>{$result['username']}</td>
        <td>{$result['email']}</td>
         <td>*********</td>
        <td>{$result['created_at']}</td>
        <td>{$result['role']}</td>
        </tr>";
    }

    echo '</table>';
}
}
 display_crud( $pdo,  $profileid);
 display_upadte_crud_error();
 display_delete_crud_error();
              ?>
            </div>
        </div>
    </section>
    <?php
    
    include 'templates/footer.php';
    ?>
</body>
</html>