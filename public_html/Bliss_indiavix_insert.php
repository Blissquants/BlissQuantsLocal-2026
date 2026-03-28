<?php
ob_start(); 
include("header.php");
 require 'db_connect.php';
require './db_connect_server.php';
    
$date=$_REQUEST['today_date'];
if(isset($_REQUEST['close']))
 {
$affected_row = 0; 
 $affected_row_server = 0;
 
//  $close=$_REQUEST['close'];
//  $prev_close=$_REQUEST['prev_close'];
//  $nse_close=$_REQUEST['nse_close'];
//  $nse_prev_close=$_REQUEST['nse_prev_close'];
$close = isset($_REQUEST['close']) ? (float)$_REQUEST['close'] : 0;
$prev_close = isset($_REQUEST['prev_close']) ? (float)$_REQUEST['prev_close'] : 0;
$nse_close = isset($_REQUEST['nse_close']) ? (float)$_REQUEST['nse_close'] : 0;
$nse_prev_close = isset($_REQUEST['nse_prev_close']) ? (float)$_REQUEST['nse_prev_close'] : 0;
 
 $indiavix_change=  round($close-$prev_close,2);
//  $indiavix_per_change=  round(($indiavix_change * 100)/$prev_close,2);
$indiavix_per_change = ($prev_close != 0) 
    ? round(($indiavix_change * 100) / $prev_close, 2) 
    : 0;
 
 $nse_change=round($nse_close-$nse_prev_close,2);
//  $nse_per_change=round(($nse_change * 100)/$nse_prev_close,2);
$nse_per_change = ($nse_prev_close != 0) 
    ? round(($nse_change * 100) / $nse_prev_close, 2) 
    : 0;
// echo $close;
 //echo $date.'&nbsp;&nbsp;'.$close.'&nbsp;&nbsp;'.$prev_close.'.&nbsp;&nbsp;'.$nse_close.'&nbsp;&nbsp;'.$nse_prev_close.'&nbsp;&nbsp;'.$indiavix_change.'&nbsp;&nbsp;'.$indiavix_per_change.'&nbsp;&nbsp;'.$nse_change.'&nbsp;&nbsp;'.$nse_per_change;  
         $rs=  mysqli_query($con,"INSERT INTO india_vix(date,close,p_close,changes,per_change,nse_close,nse_pre_close,nse_change,nse_per_change) VALUES('$date','$close','$prev_close','$indiavix_change','$indiavix_per_change','$nse_close','$nse_prev_close','$nse_change','$nse_per_change')");
          $rs=  mysqli_query($con_server,"INSERT INTO india_vix(date,close,p_close,changes,per_change,nse_close,nse_pre_close,nse_change,nse_per_change) VALUES('$date','$close','$prev_close','$indiavix_change','$indiavix_per_change','$nse_close','$nse_prev_close','$nse_change','$nse_per_change')");
           if($rs)
       {
            echo "<script type='text/javascript'>alert('India VIX Submitted');</script>";
       }
       $affected_row = $affected_row +   mysqli_affected_rows($con); 
 $affected_row_server = $affected_row_server +   mysqli_affected_rows($con_server);
        if($affected_row == 0)
            {
                $status = "unchanged";
            }
            else{
                $status = "changed";
            }
            if($affected_row_server == 0)
            {
                $status_server = "unchanged";
            }
            else{
                $status_server = "changed";
            }
            $date_stamp = date('Y-m-d H:i:s');
              $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status',num_row_change = '$affected_row',date = '$date_stamp' where table_name = 'indiavix_local'");
              $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status_server',num_row_change = '$affected_row_server',date = '$date_stamp' where table_name = 'indiavix_server'");         
          }
 else{
      $rs=  mysqli_query($con,"delete from `india_vix` where DATE = '$date' "); //insert data
       $rs=  mysqli_query($con_server,"delete from `india_vix` where DATE = '$date' "); //insert data
      print_r("<script> alert(Data deleted); </script>");
 }
  header("Location:Bliss_upload_data.php");
?>
