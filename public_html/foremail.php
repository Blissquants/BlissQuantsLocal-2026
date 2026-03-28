<?php 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$to = "ddevarshee12@gmail.com";
$subject = "test mail";
$message = "hello! this is sample email message";
$from = "blissquants@gmail.com";
$headers = "From: blissquants@gmail.com";
$res = mail($to, $subject, $message, $headers);

if($res){
    echo "yes";
}
else{
    echo "no";
} 





?>