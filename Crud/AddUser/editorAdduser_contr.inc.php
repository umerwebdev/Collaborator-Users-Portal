<?php
function editor_adduser_input_fields_empty(string $username, string $password, string $email){
    if(empty($username)||empty($email)||empty($password)){
        return true;
    }
    else{
        return false;
    }
};

function isValidUsername(string $username) {
    return preg_match('/^[a-zA-Z0-9_.]{3,20}$/', $username);
}

function adduser_username_invalid(string $username) {
    return !isValidUsername($username);
}


function adduser_email_valid(string  $email){
    if($email && !filter_var($email , FILTER_VALIDATE_EMAIL)){
        return true;
    }else {
        return false ;
    }
}

function adduser_username_taken(object $pdo, string  $username){
    if(editor_adduser_get_username( $pdo,   $username)){
       return  true;
    }else {
        return false ;
    }
}
function adduser_email_already_taken(object $pdo, string  $email){
    if(editor_adduser_get_email( $pdo,   $email)){
       return  true;
    }else {
        return false ;
    }
}