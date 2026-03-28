<?php
  //  $con_server=mysqli_connect("www.blissquants.com:3306","blissquants","bliss");
  $con_server = mysqli_connect("www.blissquants.com", "blissquants", "bliss", "bliss", 3306);
   if(!$con)
   {
       die('could not connect to databaSe:'.mysqli_error());       
   }
  $sel_db =  mysqli_select_db($con_server,"bliss");
?>
