<?php

include("./Result_check.php");

$check_obj = new Admin_data;
$array = $check_obj->get_today_result();
//echo serialize($array);
$txt = "Hello Admin, <br> <br>";
$txt .= "Today You have to update time of below script in below <br> <br>";
$txt .= "<table><tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;'><td> Script Name</td></tr>";
foreach ($array as $key => $value) {
    // echo $value;
    $txt .= "<tr border='1' style=' background-color: #474545;  color: #ffffff;'><td>$value[0]</td></tr>";
}

if(isset($array))
{
$txt .= "</table>";
$to = "Vineet Jain <vineet.jain@blissquants.com>,ADMIN <admin@blissquants.com>";
// $to ="Vineet Jain <vineet.jain@blissquants.com>";
$subject = "Today's Result    ";
$headers = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
//          $headers .="cc:Rupak Shah <rupak.shah99@gmail.com>";
mail($to, $subject, $txt, $headers);
}
$check_obj = new Admin_data;
$array = $check_obj->get_past_non_updated();
echo $txt;
