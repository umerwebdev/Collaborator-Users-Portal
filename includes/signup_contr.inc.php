<?php
function input_fields_empty(string $username, string $password, string $email){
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

function username_invalid(string $username) {
    return !isValidUsername($username);
}

function email_valid(string  $email){
    if($email && !filter_var($email , FILTER_VALIDATE_EMAIL)){
        return true;
    }else {
        return false ;
    }
}


function username_taken(object $pdo, string  $username){
    if(get_username( $pdo,   $username)){
       return  true;
    }else {
        return false ;
    }
}
function email_already_taken(object $pdo, string  $email){
    if(get_email( $pdo,   $email)){
       return  true;
    }else {
        return false ;
    }
}