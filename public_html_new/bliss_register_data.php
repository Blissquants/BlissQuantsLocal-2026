<?php
include("header.php");
//ob_start(); 

require 'db_connect.php';
require 'db_connect_server.php';

     
        $rs = mysqli_query($con_server, "select * from `bliss_register` "); //insert data
       // $data = mysqli_fetch_array($rs);
        //echo json_encode($data);
        $register_col = array('Serial','user_id', 'email', 'password', 'country', 'pincode', 'birthyear', 'interest', 'role', 'leader_name', 'passreset', 'register_date', 'status', 'name', 'mobile', 'company', 'session_id', 'plan', 'First_date', 'email_org');
     $txt="<table border='1'   width:40%><tr>";
            for($i = 0; $i < sizeof($register_col) ; $i++)
            {  
               $txt .=      "<th style='color:#474545;  background-color: rgb(132,194,37);'>". $register_col[$i] ."</th>" ;
            }
                                 $txt .=     "</tr>";
                         
           $row_num = 0;                      
         while($row=  mysqli_fetch_row($rs))
                        {$txt .= "<tr style='color:#fff;  background-color: #474545;'>";
//echo serialize($row); 
                        $row_num++;
                        $txt .=      "<td >". $row_num ."</td>" ;
                           for($j = 0; $j < sizeof($row) ; $j++)
                           {
                                 $txt .=      "<td >". $row[$j] ."</td>" ;
                           }
                          $txt .= "</tr>";
                        }                        
                                 
 $txt .=     "</table>";
                                     echo $txt; 
                                      $to ="Falguni Vahora <falguni.vahora@blissquants.com>,Falguni Vahora <sfalguni.v@gmail.com>,Vineet Jain <vineetjain495@gmail.com>";
                         // $to ="vineetjain495@gmail.com";
                            $subject="Register Detail   ".  date('Y-M-d');
                            $headers  = 'MIME-Version: 1.0' . "\r\n";
                            $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
                          //  $headers .="cc:Rupak Shah <rupak.shah99@gmail.com>";
                             $send_mail =   mail($to, $subject, $txt, $headers);
                            if($send_mail)
                            {
                                echo "<script>alert('mail has been sent');  "
                                
                                        . "</script>";
                                //header("Location:Bliss_Daily_Data_table.php");
                            }
                            else{
                                 echo "<script>alert('mail not sent. There is some problem. Try Later');  </script>";
                            }
  /*$txt .= "<tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;'><td>Total</td>"
                                   . "<td colspan='5'></td>"
                                   . "<td>".$total_current_margin."</td>"
                                   ."<td>".$total_margin."</td>"
                                  . "<td>".$total_sheet."</td>"
                                   . "<td>".$total_yesterday."</td>"
                                   . "<td>".$total_day_before_yesterday."</td>"
                                    . "<td>".$total_today."</td>"
                                    . "<td>".$total_theta."</td>"
                                    . "<td>".$total_ten_up."</td>"
                                    . "<td>".$total_ten_down."</td>"
                                 
                                   . "</tr>";*/


?>
