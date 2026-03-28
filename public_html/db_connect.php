<?php
   $con=mysqli_connect("localhost","root","","bliss");
   if(!$con)
   {
       die('could not connect to databaSe:'.mysqli_error());       
   }
  $sel_db =  mysqli_select_db($con,"bliss");
?>