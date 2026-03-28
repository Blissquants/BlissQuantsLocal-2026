<!doctype html>
<?php
 //ob_start(); 
include("header.php");
 require 'db_connect.php';
 require 'db_connect_server.php';
 
 $date=$_REQUEST['today_date'];// get previous date
 $date_split = explode('/',$date);
 $from_date = $date_split[0];
 if(isset($date_split[1]))
 {
   $to_date = $date_split[1];
 }
 else{
     $to_date =  $date_split[0];
 }
 if(isset($_REQUEST['fii_data']))
 {
 $affected_row = 0; 
 $affected_row_server = 0;
 //$con_server=mysqli_connect("www.blissquants.com:3306","blissquants","bliss"); 
 
 $fii=$_REQUEST['fii_data']; // get fii data
 $dii=$_REQUEST['dii_data']; // get dii data
 echo $date.'&nbsp;&nbsp;'.$fii.'&nbsp;&nbsp;'.$dii;  
         $rs=  mysqli_query($con,"INSERT INTO `fii_data`(DATE,FII_Net,DII_Net) VALUES('$date','$fii','$dii') ON Duplicate key update FII_Net = '$fii' ,DII_Net = '$dii'"); //insert data
                                 // INSERT INTO `fii_data`(DATE,FII_Net,DII_Net) VALUES('2018-05-03', '-148.42' , '-578.92') ON Duplicate key update FII_Net = '-148.42' ,DII_Net = '-578.92'
          // $rs_server=  mysqli_query($con_server,"INSERT INTO fii_data(DATE,FII_Net,DII_Net) VALUES('$date','$fii','$dii')");
         
        $rs=  mysqli_query($con_server,"INSERT INTO `fii_data` (DATE,FII_Net,DII_Net) VALUES('$date','$fii','$dii') ON Duplicate key update FII_Net = '$fii' ,DII_Net = '$dii'"); //insert data
       if($rs)
       {
            echo "<script type='text/javascript'>alert('FII DII Data Submitted');</script>";
       }
//   header("Location:Bliss_upload_data.php");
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
              $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status',num_row_change = '$affected_row',date = '$date_stamp' where table_name = 'fii_local'");
              $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status_server',num_row_change = '$affected_row_server',date = '$date_stamp' where table_name = 'fii_server'");
 }
 else{
      $rs=  mysqli_query($con,"delete from `fii_data` where  DATE between '$from_date' and '$to_date' "); //insert data
       $rs=  mysqli_query($con_server,"delete from `fii_data` where date between '$from_date' and '$to_date'"); //insert data
      print_r("<script> alert(Data deleted); </script>");
 }
  header("Location:Bliss_upload_data.php");
        ?>
 


        
