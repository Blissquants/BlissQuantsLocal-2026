<?php

$python = "C:/Users/FALGUNI/AppData/Local/Programs/Python/Python312/python.exe";
$script = "C:/wamp64/www/BlissQuantslocal/public_html/get_result.py";
echo shell_exec("\"$python\" \"$script\" 2>&1");
include 'bliss_iv_delete_all.php';
echo "<script>alert('Result Submitted');</script>";
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
?>
