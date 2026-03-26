<?php

function login_inputs_error(){
    if(isset(  $_SESSION['login_fields_errors'])){
        $errors=  $_SESSION['login_fields_errors'];
        foreach($errors as $error){
        echo '<p class="signup-errors">'.$error.'</p>'; 
        }
        unset( $_SESSION['login_fields_errors']);
    }
    else if(isset($_GET['signup']) && $_GET['signup']==='success'){
        echo '<br>';
     echo '<p class="signup-succesfull">Signup seccessfull please login</p>';
}
}