<!DOCTYPE html>
<?php 
//include("header.php");
echo exec('hello.py');
$output =  shell_exec('NewsScraper-master/NewsScraper.py');
echo $output;
echo "hel";
//print_r($message);