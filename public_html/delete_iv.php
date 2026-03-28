<!doctype html>
<?php
 //ob_start(); 
include("header.php");
 require 'db_connect.php';
 require 'db_connect_server.php';
 

      $rs=  mysqli_query($con,"delete from `iv` where 1 "); //insert data
       $rs=  mysqli_query($con_server,"delete from `iv` where 1 "); //insert data
      print_r("<script> alert(Data deleted); </script>");

        ?>
 


        
