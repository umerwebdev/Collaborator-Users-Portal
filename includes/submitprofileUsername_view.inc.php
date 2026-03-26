<?php
require_once 'dbh.inc.php';
function submitProfileUsername_errors(){
    if(isset($_SESSION['bioUsername-errors'])){
        $errors=$_SESSION['bioUsername-errors'];
        foreach($errors as $error){
            echo '<p>'.$error.'</p>';
        }
        unset($_SESSION['bioUsername-errors']);
    }
}