
<?php
/*By Vineet Jain to send mail for an error in ATM vol data error in VBA Excel*/
date_default_timezone_set('Asia/Kolkata');
  $today = date('Y-m-d H:i:s');
mysqli_set_charset($con,'utf8');
$txt = "AT the money macro is stopped";
                          $to ="Falguni Vahora <falguni.vahora@blissquants.com>, admin@blissquants.com,Vineet Jain <vineet.jain@blissquants.com>";
                     // $to ="Vineet Jain <vineet.jain@blissquants.com>";
                            $subject="Error Mail   ".  $today;
                            $headers  = 'MIME-Version: 1.0' . "\r\n";
                            $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
               //          $headers .="cc:Rupak Shah <rupak.shah99@gmail.com>";
                            mail($to, $subject, $txt, $headers);