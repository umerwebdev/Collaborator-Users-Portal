<?php
function input_fields_empty(string $username, string $password){
    if(empty($username)||empty($password)){
        return true;
    }
    else{
        return false;
    }
};

function is_username_wrong( array | bool $results,string $username){
    if($username && !$results['username']){
        return true;
    }else{
        return false;
    }

}
function is_password_wrong($password ,$hashpassword){
    if($password && !password_verify($password ,$hashpassword)){
        return true;
    }else{
        return false;
    }

}

