<?php
function display_upadte_crud_error()
{
    if (isset($_SESSION['editor_remove'])) {
        $errorsupdate = $_SESSION['editor_remove'];
        // print_r($_SESSION['editor_remove']) ;
        foreach ($errorsupdate as $error) {
            echo  '<p>'  . $error . '</p>';
        }
        unset($_SESSION['editor_remove']);
    }
}
// function diplay_update_form(object $pdo, $updateCrudUserid)
// {


   

       

//     }

