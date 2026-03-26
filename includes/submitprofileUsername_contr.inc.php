<?php
function check_bioUsername_empty(string $biousername ){
  if(empty($biousername)){
    return true;
  }else{
    return false;
  }
}