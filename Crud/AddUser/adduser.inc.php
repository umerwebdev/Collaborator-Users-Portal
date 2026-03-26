<?php
session_start();
include_once '../../includes/dbh.inc.php';
include_once 'adminAdduser_view.inc.php';
include_once 'editorAdduser_view.inc.php';
$profileid=$_SESSION['user_id'];
// echo $profileid;
if(!isset($_SESSION['user_id'])){
    header('location: ../../dashboard.php');
}

    $query='SELECT role FROM site_users WHERE id=:id;';
    $stmt=$pdo->prepare($query);
    $stmt->bindparam(':id',$profileid);
    $stmt->execute();
    $results=$stmt->fetch(PDO::FETCH_ASSOC);
    $currentrole=$results['role'];
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="../../style.css">
    </head>
    <body>
        <?php include_once '../../templates/header.php' ?>
        <section class="add-user">
            <div class="container">
                <div class="add-user-wrapper">
                    <h1>Add a user</h1>
                    <?php if($currentrole==='admin'){ ?>
                    <form action="adminAdduser.inc.php" class="add-user-form" method="post">
                        <div>
                            <label for="username">Username</label>    
                            <input type="username" name="username">
                        </div>
                        <div>
                        <label for="email">Email</label>    
                            <input type="email" name="email">
                        </div>
                        <div>
                            <label for="role">Role</label>  
                            <select name="role" id="role">
                                <option value="admin">Admin</option>
                                <option value="editor">Editor</option>
                                <option value="user">User</option>
                            </select>
                        </div>
                        <div>
                            <label for="password">Password</label>
                            <input type="password" name="password">
                        </div>
                        <button>Add new User</button>
                    </form>
                   <?php   adduser_inputs_error();?>
                     <?php } ?>
                     <?php if($currentrole==='editor'){ ?>

                          <form action="editorAdduser.inc.php" class="add-user-form" method="post">
                        <div>
                            <label for="username">Username</label>    
                            <input type="username" name="username">
                        </div>
                        <div>
                        <label for="email">Email</label>    
                            <input type="email" name="email">
                        </div>
                        <div>
                            <label for="role">Role</label>  
                            <select name="role" id="role">
                                <option value="editor">Editor</option>
                                <option value="user">User</option>
                            </select>
                        </div>
                        <div>
                            <label for="password">Password</label>
                            <input type="password" name="password">
                        </div>
                        <button>Add new User</button>
                    </form>
                         <?php } ?>
                </div>
            </div>
            <?php
            editor_adduser_inputs_error();
            ?>
        </section>
        <?php include_once '../../templates/footer.php' ?>
    </body>
    </html>
      
