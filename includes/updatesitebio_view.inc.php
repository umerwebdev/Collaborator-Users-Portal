<?php
function sitebio_errors(){
    if(isset($_SESSION['site_bio_errors'])){
         $errors= $_SESSION['site_bio_errors'];
         foreach($errors as $error){
            echo '<p>'.$error.'</p>';
         }
         unset($_SESSION['site_bio_errors']);

    }
}
function bio_added_successfully(){
    if(isset($_GET['bio'])&&$_GET['bio']==='added'){
         echo '<p>Bio successfully added</p>';
    }
}