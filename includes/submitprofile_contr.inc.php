<?php
function check_bio_empty(string $porfileBio ){
  if(empty($porfileBio)){
    return true;
  }else{
    return false;
  }
}