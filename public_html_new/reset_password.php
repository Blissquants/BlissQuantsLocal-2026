<!-- *********** BY AANGI *************  -->

<?php
 include './header.php';
         ?>





<?php

                    //connection
          //  $con= mysqli_connect("localhost","aangi","","aangi")or die("some error occurred during connection". mysqli_error($con));
                    $con= mysqli_connect("127.0.0.1","root","","bliss")or die("some error occurred during connection". mysqli_error($con));
                     
                     //select database
            //mysqli_select_db($con,"aangi")or die("database is not selected ");
                    mysqli_select_db($con,"bliss")or die("database is not selected ");
            
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
            
   if(isset($_POST['submit']))
   {
$newpass=$_POST['newpass'];
$newpass1=$_POST['newpass1'];
$post_username=$_POST['username'];
$code=$_GET['code'];

if($newpass == $newpass1)
{
            $encrypted_password=password_hash($newpass,PASSWORD_DEFAULT);
    
            //$encrypted_password=password_hash($newpass,PASSWORD_DEFAULT);
            $q= mysqli_query($con,"update bliss_register set password='$encrypted_password' where user_id='$post_username'") or die(mysql_error());    
            //$q= mysqli_query($con,"update bliss_register set password='$encrypted_password' where user_id='$post_username'") or die(mysql_error());
            $q= mysqli_query($con,"update bliss_register set passreset=0 where user_id='$post_username'") or die(mysql_error());
    
            echo "<script>alert('your password has been updated')</script> <a href='change_password.php'>click here to login</a>";
} else {
echo "<script>alert('password must match')</script><a href='forget_password.php?code=$code&username=$post_username'>click here to go back.";   
}
   } else {
       echo "*****************";       
}
?>


 