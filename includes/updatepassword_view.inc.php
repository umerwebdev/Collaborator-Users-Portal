<?php
 function display_passsword_errors(){
         if(isset($_SESSION['password-change'])){
            $passupderrors=$_SESSION['password-change'];
           foreach($passupderrors as $passerror){
                 echo '<p>'.$passerror.'</p>';
                }
                unset($_SESSION['password-change']);
        }else if(isset($_GET['passwordUpdate'])&&$_GET['passwordUpdate']==='success'){
                echo '<p>Password updaetd successfully</p>';
        }
    }