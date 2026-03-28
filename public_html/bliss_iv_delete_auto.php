<?php
require_once("header.php");
//ob_start(); 

require_once 'db_connect.php';
require_once 'db_connect_server.php';

        $date= date('Y-m-d');

        
        $rs = mysqli_query($con, "delete from `iv` where Time = '$date' "); //insert data
        $rs = mysqli_query($con_server, "delete from `iv` where Time = '$date' "); //insert data
  sleep(5);
  require_once("iv_insert_nse.php");
  
sleep(60);
include 'db_connect.php';
include 'db_connect_server.php';
        $rs = mysqli_query($con, "delete from `iv_user` where Time = '$date' "); //insert data
        $rs = mysqli_query($con_server, "delete from `iv_user` where Time = '$date' "); //insert data
    sleep(5);
    require_once('iv_insert_user.php');
    sleep(60);

    

include 'db_connect.php';
include 'db_connect_server.php';
        $rs = mysqli_query($con, "delete from `iv_close5` where Time = '$date' "); //insert data
        $rs = mysqli_query($con_server, "delete from `iv_close5` where Time = '$date' "); //insert data
    sleep(5);
    require_once('./IV_Insert_close.php');


?>
