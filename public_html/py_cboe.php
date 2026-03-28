<!DOCTYPE html>
<?php 
#include("header.php");
//date_default_timezone_set('Asia/Kolkata');
//echo exec('hello.py');
//$output =  shell_exec('C:\Users\bliss\PycharmProjects\testpy1\venv2\Scripts\python.exe C:/Users/bliss/Downloads/NewsScraper-master/NewsScraper-master/NewsScraper.py');
//echo $output;


$command = 'C:/Users/Vineeeeeet/PycharmProjects/PycharmProjects/NSEpy_data/venv/Scripts/python.exe C:/Users/Vineeeeeet/PycharmProjects/PycharmProjects/NSEpy_data/venv/get_result_data.py 2>&1';
echo shell_exec($command);

//print_r($message);