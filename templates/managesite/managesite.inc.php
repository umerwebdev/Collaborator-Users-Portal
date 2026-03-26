<?php
session_start();
include_once '../../includes/dbh.inc.php';
include_once '../../forms/userportal_logo_view.inc.php';
include_once '../../includes/updatetitle_view.inc.php';
include_once '../../includes/updatesitebio_view.inc.php';
if(!isset($_SESSION['user_id'])){
     header('location: ../../index.php');
     exit;
 }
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
    <?php 
     $profileId=$_SESSION['user_id'];
echo $profileId;
include_once '../header.php';
    ?>
    <section class="profile-page-section">
        <div class="container">
        <div class="profile-page-wrapper">
            <div class="profile-section">
                <div class="profile-photo">
                    <?php
display_site_logo( $pdo,$profileid);
                    ?>
                </div>
                <div class="profile-uplode-btn">
                 <label class="circle-upload" title="Edit Profile Image">
  <form id="uploadForm" action="../../forms/userportal_logo.inc.php" method="post" enctype="multipart/form-data">
    <input id="fileInput" type="file" name="profileImage" hidden>
  </form>
  <span class="icon" onclick="document.getElementById('fileInput').click()">&#9998;</span>
</label>
                </div>
                <div class="username">
                </div>
                <div class="profile-section-realtime-bio">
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
                                <form action="../../includes/updatetitle.inc.php" method="post">
                                    <input type="text" id="profile-name" name="sitetitle" placeholder="Update site title">
                                    <button>Update Site Title</button>
                                </form>
                                <?php
                                sittitle_errors();
                                title_added_successfully();
                                ?>
                            
                            </div>
                            <h3>Overview</h3>
                            <form action="../../includes/updatesitebio.inc.php" method="post">
                              <textarea name="site_bio" placeholder="Bio" rows="5" cols="50" maxlength=300 ></textarea>
                                <button>Update Website Bio</button>
                            </form>
                            <?php
                            sitebio_errors();
                            bio_added_successfully();
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <?php
                check_username( $pdo,$profileid);
        ?>
    </section>
        <?php include_once '../footer.php';  ?>
    <script src="submitprofile.js"></script>
</body>
</html>