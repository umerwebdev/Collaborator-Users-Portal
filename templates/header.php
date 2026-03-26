<?php
$profileid=$_SESSION['user_id'];
// echo $profileid;
$query='SELECT role FROM site_users WHERE id=:id;';
$stmt=$pdo->prepare($query);
$stmt->bindparam(':id',$profileid);
$stmt->execute();
$results=$stmt->fetch(PDO::FETCH_ASSOC);
$currentrole=$results['role'];
function display_add_user_btn(string $currentrole){
    if($currentrole==='admin'||$currentrole==='editor'){
        echo '<div class="Logout-btn">
                        <a href="/FinalPhpProject/Crud/AddUser/adduser.inc.php">
                           Add User
                        </a>
                    </div>';
    }
}
function manage_site(string $currentrole){
    if($currentrole==='admin'){
        echo '<div class="Logout-btn">
                        <a href="/FinalPhpProject/templates/managesite/managesite.inc.php">
                           Manage Website
                        </a>
                    </div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/FinalPhpProject/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-wrapper">
                
                <div class="header-navigations">
                
                        <ul>
                            <li>
                                <?php
                    $navLinks=array(
                        'Profile Page'=>'/FinalPhpProject/profilepage.php',
                        'Dashboard'=>'/FinalPhpProject/dashboard.php'
                    );
                    foreach($navLinks as $text=>$url){
                       echo  '<a href="'.$url. '" class="header-navigation">'.$text. '</a>';
                    }
                                ?>
                            </li>
                        </ul>
                   
                </div>
                <div class="header-profile-section">
                    <form action="" class="search-by-role" method="post" autocomplete="off" id="search-form">
                        <input type="search" name="search" placeholder="Search By Role" id="search-input">
                    </form>
                    <div id="search-Results">
                        <!-- <p class="final-search-results"></p> -->
                    </div>
                </div>
                <div class="header-buttons">
                    
                    <?php 
                    display_add_user_btn($currentrole);
                    ?>
                    <?php 
                   manage_site( $currentrole)
                    ?>
                    <div class="logout-btn-site">
                        <a href="/FinalPhpProject/includes/logout.inc.php">Logout</a>
                    </div>
                </div>
            </div>
        </div>
</header>
<script src="/FinalPhpProject/searchform.js"></script>
</body>
</html>