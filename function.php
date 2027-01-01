<?php
require_once("config.php");


function set_message($message){
    
    if(!empty($message)){
        $_SESSION['message'] = $message;
    }else {
        
        $message = "";
    }
}

function display_message(){
    
   if(isset($SESSION['message'])){
       
       echo $_SESSION['message'];
       unset($_SESSION['message']);
   } 
}


function token_generator(){
    
  $token = $_SESSION['token'] = md5(uniqid(mt_rand(), true));
    return $token;
}

function clean($string){
    return htmlentities($string);
    
}

function row_count($result){
    return mysqli_num_rows($result);
    
}


function redirect($location) {
    
    header("Location: {$location}");
}

function query($sql) {
    
    global $connection;

    return mysqli_query($connection, $sql);  
}

function confirm($result) {
    
    global $connection;

    if(!$result) {
    die ("QUERY FAILD" . mysqli_error($connection));

   } 
}

function escape_string($string) {
    
    global $connection;
    return mysqli_real_escape_string($connection, $string);    
}   
    
function fetch_array($result) {
    
    return mysqli_fetch_array($result);    
} 
?>