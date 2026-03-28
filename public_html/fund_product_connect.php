
<style>
    #fix_width{
        width: 75px;
    }
</style>
<?php

require 'db_connect.php';
mysqli_set_charset($con,'utf8');
 $sql = "SELECT Account,Product FROM `bliss_fund_product` WHERE SERIAL < 5 or SERIAL = 200 order by SERIAL ASC";
                  $result=mysqli_query($con,$sql); //excute query        
            $n=mysqli_num_rows($result); // give number of rows   
                if($n>0)
                {$i = 0;
                 $txt="<table border='1' style=' background-color: #474545;  color: #ffffff;' width:40%><tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;'>"
                         . "<th>Account</th>"
                                    . "<th>Prod</th>"
                                    . "<th>Cash</th>"
                                    . "<th>holding</th>"
                                    . "<th>Coll</th>"
                         
                                . "<th>M_use</th>"
                                . "<th>M_Avbl</th>"
                                    . "<th>M2M</th>"
                                    . "<th>Position<table border='1' style=' background-color: #474545;  color: #ffffff; width:100%;'>
                                
                           
                         <tr>
            <td style=' width: 75px;'>Scrip</td>
            <td style=' width: 75px;'>Position</td>
            <td style=' width: 75px;'>Quantity</td>
            <td style=' width: 75px;'>Price</td>
             <td style=' width: 100px;'>5%_Gap_Diff</td>       
              <td  style=' width: 100px;'>10%_Gap_Diff</td>
             </table></th>"
                                
                                    ."</tr>";
                date_default_timezone_set('Asia/Kolkata');
                $today = date('Y-m-d H:i:s');
                    while($row=mysqli_fetch_row($result)) //fetch row one by one in loop
                    {    IF($row[0] != 'REMARK'){
                        $account_arr[$i]= $row[0];
                        $product = $_POST[$account_arr[$i]."product"];
                        $cash = $_POST[$account_arr[$i]."cash"];
                        $mas = $_POST[$account_arr[$i]."mas"];
                        $margin = $_POST[$account_arr[$i]."margin"];
                        $m_avail = $_POST[$account_arr[$i]."m_avail"];
                        $m2m = $_POST[$account_arr[$i]."m2m"];
                        $position = $_POST[$account_arr[$i]."position"];
                         $holding = $_POST[$account_arr[$i]."holding"];
                        $single_position = explode("\n", $position);
                         $rs =  mysqli_query($con,"UPDATE bliss_fund_product SET Product='$product',CashAvailable='$cash',holding='$holding',MarginAgainstStock='$mas',Margin='$margin',m_avail='$m_avail',M2M='$m2m',Position='$position',date='$today' WHERE Account ='$account_arr[$i]'");
                       //  echo "$cash";
                         $txt_position = "";
                         if($position)
                         {
                            
                         $txt_position = "<table border='1' style=' background-color: #474545;  color: #ffffff; width:100%;'><tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;'>";
                        $total_five  = ""; //total scrip five percent change of future price
                        $total_ten  = "";
                        $total_qty = 0;
                         for($k = 0 ; $k < sizeof($single_position);$k++)
                         { // $position_parts = preg_split('/\s+/', $single_position[$k]);
                             $five_change = ""; // five percent change in future proce
                             $ten_change ="";
                           
                             $position_parts =explode(" ", $single_position[$k]);// split by space
                             echo serialize($position_parts);
                              if(strtoupper($position_parts[1])== "FO")
                             {
                                 $five_change = ABS(Round(($position_parts[3] * 0.05) *  $position_parts[2])); //(price * 0.05) * lot_size
                                 $ten_change = ABS(Round(($position_parts[3] * 0.10) *  $position_parts[2]));
                             
                                 $txt_position .= "<tr ><td style=' width: 75px;'>".$position_parts[0]."</td><td style=' width: 75px;'>".strtoupper($position_parts[1])."</td><td  style=' width: 75px;'>".$position_parts[3]."</td><td style=' width: 75px;'>".$position_parts[2]."</td><td style=' width: 100px;'>".$five_change."</td><td style=' width: 100px;'>".$ten_change."</td></tr>";
                             $total_qty = $total_qty + $position_parts[3];
                                 
                             }
                             else{//$call_put_flag, $S, $X, $T, $r, $v)
                                // $five_change_spot = 
                                 if(isset($position_parts[5])){
                                 $strike_option = preg_split('#(?<=\d)(?=[a-z])#i', $position_parts[1]);// split letter and number
                               //S  $spot_five_change = $strike_option[0] * 0.05;
                                // echo $strike_option[1];
                                 if($strike_option[1] == "ce" || $strike_option[1] == "CE")
                                 {
                                     $op = 'c';
                                 }
                                 elseif($strike_option[1] == "pe" ||     $strike_option[1] == "PE"){
                                      $op = 'p';
                                 }
                                 
                                 
                                 if(($position_parts[2]>0 && $op == "c") || ($position_parts[2]<0 && $op == "p"))
                                 {
                                        $spot_five_change = $position_parts[4] - ($position_parts[4] * 0.05);
                                        $spot_ten_change = $position_parts[4] - ($position_parts[4] * 0.1);
                                 }
                                 elseif(($position_parts[2]<0 && $op == "c")|| ($position_parts[2]>0 && $op == "p"))
                                 {
                                     $spot_five_change = $position_parts[4] + ($position_parts[4] * 0.05);
                                     $spot_ten_change = $position_parts[4] + ($position_parts[4] * 0.1);
                                 }
                                            $option_price = BlackScholes ($op,$spot_five_change,$strike_option[0],$position_parts[6]/365,0.01,$position_parts[5]);
                                       
                                           $five_change =  ABS((Round($option_price,1) - $position_parts[3]) * ABS($position_parts[2]));  
                                            $option_price = BlackScholes ($op,$spot_ten_change,$strike_option[0],$position_parts[6]/365,0.01,$position_parts[5]);
                                     //       echo $option_price."<br>";
                                            $ten_change =  ABS((Round($option_price,1) - $position_parts[3]) * ABS($position_parts[2])); ;  
                               //  $ten_change = Round($option_price,1);
                                }
                                $txt_position .= "<tr ><td style=' width: 75px;'>".$position_parts[0]."</td><td style=' width: 75px;'>".strtoupper($position_parts[1])."</td><td  style=' width: 75px;'>".$position_parts[2]."</td><td style=' width: 75px;'>".$position_parts[3]."</td><td style=' width: 100px;'>".$five_change."</td><td style=' width: 100px;'>".$ten_change."</td></tr>";
                                 $total_qty = $total_qty + $position_parts[2];          
                                }
                             
                         $total_five = $total_five + $five_change;
                             $total_ten = $total_ten + $ten_change;
                          }
                          $txt_position .= "<tr ><td colspan ='2' style=' width: 75px;'> Total DD</td><td colspan ='2'  style=' width: 75px;'>".$total_qty."</td><td style=' width: 75px;'>".$total_five."</td><td style=' width: 75px;'>".$total_ten."</td></tr>";
                         $txt_position .= "</table >";
                    }
                         $txt .= "<tr ><td>".$account_arr[$i]."</td>"
                                   . "<td>".$row[1]."</td>"
                                   . "<td>".$cash."</td>"
                                  ."<td>".$holding."</td>"
                                   ."<td>".$mas."</td>"
                                    . "<td>".$margin."</td>"
                                 . "<td>".$m_avail."</td>"
                                   . "<td>".$m2m."</td>"
                                   . "<td>".$txt_position."</td>"
                                   . "</tr>";
                        
                          
                          
                        $i++;
                    }
                    else{
                         $account_arr[$i]= $row[0];
                   //    echo "d".$_POST["remark"];
                        $position = $_POST["remark"];
                        
                        $rs =  mysqli_query($con,"UPDATE bliss_fund_product SET Position='$position',date='$today' WHERE Account ='$account_arr[$i]'");
                       //  echo "$cash";
                         $txt .= "<tr style='background-color:#FFFF00;color:#000;'><td>".$account_arr[$i]."</td>"
                                   . "<td COLSPAN='7'>".$position."</td>"
                                                                    
                                    
                                   . "</tr>";
                        
                          
                          
                        $i++;
                    }
                    }
                        $txt .="</table>";
                }
               // echo $txt;
          //      echo "<script>alert(".htmlspecialchars(json_encode($txt)).") </script>";
                if($_POST['enter'])
                {
                          $to ="Falguni Vahora <falguni.vahora@blissquants.com>,Falguni Vahora <sfalguni.v@gmail.com>,Samir Vahora <sam.vahora23@gmail.com> , admin@blissquants.com,Rupak Shah <rupak.shah99@gmail.com>";
                     // $to ="Vineet Jain <vineet.jain@blissquants.com>";
                            $subject="Bliss Fund   ".  $today;
                            $headers  = 'MIME-Version: 1.0' . "\r\n";
                            $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
               //          $headers .="cc:Rupak Shah <rupak.shah99@gmail.com>";
                            mail($to, $subject, $txt, $headers);
                }
      header("Location:Bliss_Fund_Product.php");


function BlackScholes ($call_put_flag, $S, $X, $T, $r, $v)
{
$r= $r / 100;
$v = $v / 100;
$d1 = ( log($S / $X) + ($r + pow($v, 2) / 2) * $T ) / ( $v * pow($T, 0.5) );
$d2 = $d1 - $v * pow($T, 0.5);
if ($call_put_flag == 'c') {
return $S * CND($d1) - $X * exp( -$r * $T ) * CND($d2);
$nom = "Call Price";
} else {
return $X * exp( -$r * $T ) * CND(-$d2) - $S * CND(-$d1);
$nom = 4;
//"Put Price";
}
}
function CND ($x) {
$Pi = 3.141592653589793238;
$a1 = 0.319381530;
$a2 = -0.356563782;
$a3 = 1.781477937;
$a4 = -1.821255978;
$a5 = 1.330274429;
$L = abs($x);
$k = 1 / ( 1 + 0.2316419 * $L);
$p = 1 - 1 / pow(2 * $Pi, 0.5) * exp( -pow($L, 2) / 2 ) * ($a1 * $k + $a2 * pow($k, 2) + $a3 * pow($k, 3) + $a4 * pow($k, 4) + $a5 * pow($k, 5) );
if ($x >= 0) {
return $p;
} else {
return 1-$p;
}
}
?>