<?php

include("./Result_check.php");
$today = date('Y-m-d');
 $day_before = date('Y-m-d', strtotime('-3 days', strtotime($today)));
$check_obj = new Admin_data;
$array = $check_obj->get_past_non_updated($day_before);
//echo serialize($array);
$counter_check = 0 ;
$txt = "Hello Admin, <br> <br>";
$txt .= "Today You have to update time of below script in below <br> <br>";
$txt .= "<table><tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;'> <td> Scrip </td> <td> Date </td> <td> Time </td>";
foreach ($array as $key => $value) {
    // echo $value;
    
   $txt .= " <tr border='1' style=' background-color: #474545;  color: #ffffff;' width:40%><th>".$value[0]."</th>";
        $txt .= "<th>".$value[1]."</th>";
            $txt .= "<th>$value[2]</th>";
            $txt .= "</tr>";
            $counter_check++;
}

if($counter_check != 0)
{
$txt .= "</table>";
$to = "Vineet Jain <vineet.jain@blissquants.com>,ADMIN <admin@blissquants.com>,Falguni Vahora <falguni.vahora@blissquants.com>,Falguni Vahora <sfalguni.v@gmail.com>";
// $to ="Vineet Jain <vineet.jain@blissquants.com>";
$subject = "Rsult Time Not uploaded";
$headers = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
//          $headers .="cc:Rupak Shah <rupak.shah99@gmail.com>";
mail($to, $subject, $txt, $headers);
}
//$check_obj = new Admin_data;
//$array = $check_obj->get_past_non_updated();
echo $txt;
