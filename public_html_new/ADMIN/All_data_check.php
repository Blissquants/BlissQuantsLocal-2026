<?php

include("./Result_check.php");

$check_obj = new Admin_data;
$array = $check_obj->get_all_data_status();
//echo serialize($array);
$txt = "Hello Admin, <br> <br>";
$txt .= "Today's data upload status <br> <br>"
        . "Number of changes indication <br>"
        . "1. -1 indicate error in query <br>"
        . "2. 0 indicate no data uploaded <br>"
        . "3. >0 number is indicate row uploaded <br><br>";
$txt .= "<table><tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;'> <td> Table </td> <td> status </td> <td> no of changes </td><td> last changes </td><td> Expected </td></tr>";
foreach ($array as $key => $value) {
    // echo $value;
   $txt .= " <tr border='1' style=' background-color: #474545;  color: #ffffff;' width:40%><th>".$value[1]."</th>";
        $txt .= "<th>".$value[2]."</th>";
            $txt .= "<th>$value[3]</th>";
             $txt .= "<th>$value[4]</th>";
             $txt .= "<th>$value[5]</th>";
            $txt .= "</tr>";
}

if(isset($array))
{
$txt .= "</table>";
$to = "Vineet Jain <vineet.jain@blissquants.com>,ADMIN <admin@blissquants.com>,Falguni Vahora <falguni.vahora@blissquants.com>,Falguni Vahora <sfalguni.v@gmail.com>";
// $to ="Vineet Jain <vineet.jain@blissquants.com>";
$subject = "Data upload status";
$headers = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
//          $headers .="cc:Rupak Shah <rupak.shah99@gmail.com>";
mail($to, $subject, $txt, $headers);
}
//$check_obj = new Admin_data;
//$array = $check_obj->get_past_non_updated();
echo $txt;
