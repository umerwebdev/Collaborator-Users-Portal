  <?php
  $profileid = $_SESSION['user_id'];
  function display_site_logo(object $pdo,$profileid){
      $query = 'SELECT profile_photo FROM site_users  WHERE id=:id ;';
      $stmt = $pdo->prepare($query);
      $stmt->bindParam(':id', $profileid);
      $stmt->execute();
      $fetchprofileimg = $stmt->fetch(PDO::FETCH_ASSOC);
      $porfileimgcode = $fetchprofileimg['profile_photo'];
      $profileimg = substr($porfileimgcode, 3);
      echo '<img src="' . $profileimg . '" alt="porfile-img" class="profile-img-dynamic">';
    }
    function check_username(object $pdo, $profileid){
           $query = 'SELECT username FROM site_users  WHERE id=:id;';
      $stmt = $pdo->prepare($query);
      $stmt->bindParam(':id', $profileid);
      $stmt->execute();
      $results = $stmt->fetch(PDO::FETCH_ASSOC);
      foreach($results as $result){
        echo '<p>' .$result.'</p>';
      }
    }