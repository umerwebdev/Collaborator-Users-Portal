<?php
function editor_adduser_inputs_error(){
    if(isset(  $_SESSION['adduser_errors'])){
        $errors=  $_SESSION['adduser_errors'];
        foreach($errors as $error){
        echo '<p class="signup-errors">'.$error.'</p>'; 
        }
        unset( $_SESSION['adduser_errors']);
    }
    else if(isset($_GET['user']) && $_GET['user']==='added'){
        echo '<br>';
     echo '<p class="signup-succesfull">Successfully Added</p>';
}
}