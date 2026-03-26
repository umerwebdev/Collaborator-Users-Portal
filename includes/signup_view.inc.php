<?php

function show_errors(){
    if(isset($_SESSION['login_fields_errors'])){
        $errors=$_SESSION['login_fields_errors'];
        foreach($errors as $error){
            echo '<p class="signup-errors">'.$error.'</p>';
        }
        unset($_SESSION['login_fields_errors']);
          
    }
}