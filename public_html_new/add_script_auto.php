<?php
//if(isset($_POST['add_scripts']))
//{
$script = "doms" ; #$_POST['add_scripts'];
echo $script;
//    $data = explode(" ", $nifty_year);
    //$data= array(2018, 10, 27 );
//print(serialize($data));
/*$nifty_month = $_POST['nifty_month'];
$nifty_date = $_POST['nifty_date'];*/
//$data = array($nifty_year, $nifty_month, $nifty_date );
$return = shell_exec("C:/Users/Vineeeeeet/PycharmProjects/NSE_py_data_1/venv/Scripts/python.exe C:/Users/Vineeeeeet/PycharmProjects/NSE_py_data_1/venv/py_create_script.py ". escapeshellarg(json_encode($script)));
//print(serialize($return));
 echo "<script type='text/javascript'>alert('Added script ".$return."');</script>";

//}
//else{
//   echo "<script type='text/javascript'>alert('No Data Selected');</script>";
//   
//}
//header("Location:All_task.php");     