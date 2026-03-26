<?php
function sittitle_errors(){
    if(isset($_SESSION['site_title_errors'])){
         $errors= $_SESSION['site_title_errors'];
         foreach($errors as $error){
            echo '<p>'.$error.'</p>';
         }
         unset($_SESSION['site_title_errors']);

    }
}
function title_added_successfully(){
    if(isset($_GET['title'])&&$_GET['title']==='added'){
         echo '<p>Title successfully added</p>';
    }
}