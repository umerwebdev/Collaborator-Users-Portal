<?php
require_once 'dbh.inc.php';
function submitProfile_errors(){
    if(isset($_SESSION['bio-errors'])){
        $errors=$_SESSION['bio-errors'];
        foreach($errors as $error){
            echo '<p>'.$error.'</p>';
        }
        unset($_SESSION['bio-errors']);
    }
}