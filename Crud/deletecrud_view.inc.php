<?php
function display_delete_crud_error()
{
    if (isset($_SESSION['editor_remove_admin'])) {
        $errorsupdate = $_SESSION['editor_remove_admin'];
        // print_r($_SESSION['editor_remove_admin']) ;
        foreach ($errorsupdate as $error) {
            echo  '<p>'  . $error . '</p>';
        }
        unset($_SESSION['editor_remove_admin']);
    }
}