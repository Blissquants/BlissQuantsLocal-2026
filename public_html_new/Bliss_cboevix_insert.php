<?php
ob_start(); 
include("header.php");
 require 'db_connect.php';
  require './db_connect_server.php';
   /*global server connection */

 $affected_row = 0; 
 $affected_row_server = 0;
 /*global server connection */
$date=$_REQUEST['today_date'];
if(isset($_REQUEST['open']))
 {
 
 $open=$_REQUEST['open'];
 $high=$_REQUEST['high'];
 $low=$_REQUEST['low'];
 $close=$_REQUEST['close'];
 
 //echo $date.'&nbsp;&nbsp;'.$fii.'&nbsp;&nbsp;'.$dii;  
         $rs=  mysqli_query($con,"INSERT INTO cboevix(date,open,high,low,close) VALUES('$date','$open','$high','$low','$close')");
          $rs_server=  mysqli_query($con_server,"INSERT INTO cboevix(date,open,high,low,close) VALUES('$date','$open','$high','$low','$close')");
       if($rs)
       {
            echo "<script type='text/javascript'>alert('CBOE VIX Submitted');</script>";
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
              $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status',num_row_change = '$affected_row',date = '$date_stamp' where table_name = 'cboe_local'");
              $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status_server',num_row_change = '$affected_row_server',date = '$date_stamp' where table_name = 'cboe_server'");
         
          
       
          }
 else{
      $rs=  mysqli_query($con,"delete from `cboevix` where DATE = '$date' "); //insert data
       $rs=  mysqli_query($con_server,"delete from `cboevix` where DATE = '$date' "); //insert data
       print_r("<script> alert(Data deleted);    </script>");
 }
    header("Location:Bliss_upload_data.php");
?>
