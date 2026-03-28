<!DOCTYPE html>
<?php 
//include("header.php");
echo exec('hello.py');
///$output =  shell_exec('NewsScraper-master/NewsScraper.py');
//print_r($output);
// This is the data you want to pass to Python
$data = array('as', 'df', 'gh');

// Execute the python script with the JSON data
$result = shell_exec('C:\Users\bliss\PycharmProjects\NSEpy_data\venv\Scripts\python.exe C:/Users/bliss/PycharmProjects/NSEpy_data/venv/get_nse_data.py' );

// Decode the result
$resultData = json_decode($result, true);

// This will contain: array('status' => 'Yes!')
var_dump($resultData);