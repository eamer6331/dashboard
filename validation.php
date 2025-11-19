<?php

function isempty($input){
if(empty($input)){
   return true; 
}
return false;
}
function max_string($string,$length){
    if(strlen($string)> $length){
return true;
    }
    return false;

}
function min_string($string,$length){
    if (strlen($string) < $length) {
        return true;
    }
    return false;
}

function emailvalidate($email){
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        return true;
    }
    return false;
}

function confirmpassword($input1,$input2){
if($input1!=$input2){
    return true;
}
return false;
}



?>