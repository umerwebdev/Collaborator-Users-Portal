<?php
 function update_field_empty(string $currentPassword,string $updatePassword){
            if(empty($currentPassword)||empty($updatePassword)){
                return true;
            } else{
                return false;
            }
        }

        function check_current_password(object $pdo,string $currentPassword){
           if (!get_current_password($pdo ,$currentPassword)){
            return true;
           }else{
            return false;
           }
        }