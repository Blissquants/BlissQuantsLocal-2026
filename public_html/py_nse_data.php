<?php
if(isset($_POST['nifty_year']))
{
    $nifty_year = $_POST['nifty_year'];
    $data = explode(" ", $nifty_year);
    //$data= array(2018, 10, 27 );
//print(serialize($data));
/*$nifty_month = $_POST['nifty_month'];
$nifty_date = $_POST['nifty_date'];*/
//$data = array($nifty_year, $nifty_month, $nifty_date );
$return = shell_exec("C:/Users/Vineeeeeet/PycharmProjects/NSE_py_data_1/venv/Scripts/python.exe C:/Users/Vineeeeeet/PycharmProjects/NSE_py_data_1/venv/get_nse_data.py ". escapeshellarg(json_encode($data)));
//print(serialize($return));
 echo "<script type='text/javascript'>alert('Nifty IndiaVIX Submitted ".$return."');</script>";

}
else{
   echo "<script type='text/javascript'>alert('No Data Selected');</script>";
   
}
header("Location:All_task.php");     
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

