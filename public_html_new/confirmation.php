<?php
include_once('register.php'); 
$passkey = $_GET['passkey'];
$email = $_GET['email'];       
       $funObj = new register(); 
        
     $user = $funObj->confirm_update($passkey,$email);  
        if ($user) {  
            // Registration Success  
          header("location:Bliss_Daily_Data_Display.php"); 
        }    
        
        
 /* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */       
  ?>      


