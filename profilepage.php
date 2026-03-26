 <?php
 require_once 'includes/dbh.inc.php';
 require_once 'includes/configSessions.inc.php';
 require_once 'includes/submitprofile_model.inc.php';
 require_once 'includes/submitprofile_view.inc.php';
 require_once 'includes/submitprofileUsername_view.inc.php';
 require_once 'includes/submitprofileUsername_model.inc.php';
 require_once 'includes/updatepassword.inc.php';
 require_once 'includes/updatepassword_view.inc.php';
 if(!isset($_SESSION['user_id'])){
     header('location: /index.php');
     exit;
 }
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
    // global $biorole;
    // global $createdAt;
    // global $email;

    include './templates/header.php';
        $profileId=$_SESSION['user_id'];
        $query='SELECT email,role,created_at FROM site_users WHERE id=:id;';
        $stmt=$pdo->prepare($query);
        $stmt->bindParam(':id',$profileId);
        $stmt->execute();
        $results=$stmt->fetch(PDO::FETCH_ASSOC);
        // print_r($results);
        $biorole=$results['role'];
        $email=$results['email'];
        $createdAt=$results['created_at'];
    ?>
    <section class="profile-page-section">
        <div class="container">
        <div class="profile-page-wrapper">
            <div class="profile-section">
                <div class="profile-photo">
                    <?php
                    $profileid = $_SESSION['user_id'];
                    $query = 'SELECT profile_photo FROM site_users  WHERE id=:id ;';
                    $stmt=$pdo->prepare($query);
                    $stmt->bindParam(':id',$profileid);
                    $stmt->execute();
                    $fetchprofileimg=$stmt->fetch(PDO::FETCH_ASSOC);
                    $porfileimgcode=$fetchprofileimg['profile_photo'];
                    $profileimg=substr($porfileimgcode,3);
                   echo '<img src="' .$profileimg .'" alt="porfile-img" class="profile-img-dynamic">';
                    ?>
                </div>
                <div class="profile-uplode-btn">
                 <label class="circle-upload" title="Edit Profile Image">
  <form id="uploadForm" action="forms/uplodeimg.inc.php" method="post" enctype="multipart/form-data">
    <input id="fileInput" type="file" name="profileImage" hidden>
  </form>
  <span class="icon" onclick="document.getElementById('fileInput').click()">&#9998;</span>
</label>
                </div>
                <div class="username">
                   <?php
                   display_bioUsername();
                   ?>
                </div>
                <div class="profile-section-realtime-bio">
                    <?php
                    display_bio();
                    ?>
                </div>
            </div>
            <div class="profile-bio-section">
                <div class="profile-bio-section-tabs">
                    <div class="profile-section-overview-tab">
                        <p>Overview</p>
                    </div>
                </div>
                <div class="profile-section-tab-content">
                    <div class="profile-section-overview">
                        <div class="profile-section-main-overview">
                            <div class="profile-username">
                                <form action="includes/submitprofileUsername.inc.php" method="post">

                                    <input type="text" id="profile-name" name="bioUsername" placeholder="Update bioUsername">
                                    <button>Update Username</button>
                                </form>
                                <?php
                                submitProfileUsername_errors();
                                ?>
                            </div>
                            <h3>Overview</h3>
                            <form action="includes/submitprofile.inc.php" method="post">
                              <textarea name="bio" placeholder="Bio" rows="5" cols="50" maxlength=235 ></textarea>
                                <button>Update Bio</button>
                            </form>
                            <?php
                            submitProfile_errors();
                            ?>
                            <div class="user-role">
                                <h3>Role: </h3>
                                <?php
                                echo '<p>'.$biorole.'</p>';
                                ?>
                            </div>

                            <div class="profile-creation-date">
                                <h3>Created At: </h3><?php
                               echo  '<p>'.$createdAt.'</p>';
                                ?>
                            </div>
                            <div class="user-email">
                                <h3>Email:</h3><?php
                                echo '<p>'.$email.'</p>';
                                ?>
                            </div>
                             <div class="profile-username">
                                <h3>Update Password</h3>
                                <form action="includes/updatepassword.inc.php" method="post">
                                    <input type="text" name="currentpassword" placeholder="Current Password">
                                    <input type="text" name="updatePassword" placeholder="New Password">
                                    <button>Update Password</button>
                                </form>
                                <?php
                              display_passsword_errors();
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
        <?php include './templates/footer.php';?>

    <script src="submitprofile.js"></script>
</body>
</html>