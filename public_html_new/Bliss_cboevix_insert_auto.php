<?php
ob_start(); 

if(isset($_POST['cboe_days_before']))
{
$days_before = $_POST['cboe_days_before'];

}
else{
    $days_before =  0;
   
}
// $days_before = 1;

include("header.php");
 require 'db_connect.php';
  require 'db_connect_server.php';
   /*global server connection */

 $affected_row = 0; 
 $affected_row_server = 0;
 require_once "php-quandl-master/Quandl.php";
 /*global server connection */
$api_key = "YOUR_KEY_HERE";
$api_key = "Y7iNs1yEoNkuGaVLyEz4";
$quandl = new Quandl("");
$data = $quandl->getSymbol("CBOE/VIX");
// var_dump($data);
function example3($api_key, $symbol) {
		$quandl = new Quandl($api_key);
		print $quandl->last_url;
                $quandl->format = "json";
		return $quandl->getSymbol($symbol, [
                      "sort_order"      => "desc", // asc|desc
			"exclude_headers" => true,
			"rows"            => 10,
			"column"          => 4, // 4 = close price
			"trim_start" => "today-5 days",
			"trim_end"   => "today",
                  
		]);
	}
        $api_key = "Y7iNs1yEoNkuGaVLyEz4";
	$symbol  = "CBOE/VIX";

	// Modify this call to any `exampleN` to check different samples
	$data = example3($api_key, $symbol);
	$json = json_decode($data, true);
    // var_dump($data);
    echo $data;
    echo $json;
    // var_dump($json);
    // var_dump($json);
$date = $json['dataset']['data'][$days_before][0];
$open=$json['dataset']['data'][$days_before][1];
 $high=$json['dataset']['data'][$days_before][2];
 $low=$json['dataset']['data'][$days_before][3];
 $close=$json['dataset']['data'][$days_before][4];

 echo $date;
 
//  echo $date.'&nbsp;&nbsp;'.$fii.'&nbsp;&nbsp;'.$dii;  
  $rs_server=  mysqli_query($con_server,"INSERT INTO cboevix(date,open,high,low,close) VALUES('$date','$open','$high','$low','$close')ON DUPLICATE KEY UPDATE close = '$close'");

         $rs=  mysqli_query($con,"INSERT INTO cboevix(date,open,high,low,close) VALUES('$date','$open','$high','$low','$close') ON DUPLICATE KEY UPDATE close = '$close'");
                if($rs)
       {
            
            echo "<script type='text/javascript'>alert('CBOE VIX Submitted');</script>";
            
       }
        $affected_row = $affected_row +   mysqli_affected_rows($con); 
 $affected_row_server = $affected_row_server +   mysqli_affected_rows($con_server);
       
        if($affected_row == 0)
            {
                $status = "unchanged";
            }
            else{
                $status = "changed";
            }
            if($affected_row_server == 0)
            {
                $status_server = "unchanged";
            }
            else{
                $status_server = "changed";
            }
            $date_stamp = date('Y-m-d H:i:s');
            // $date_stamp = "2022-06-09 11:03:23";

              $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status',num_row_change = '$affected_row',date = '$date_stamp' where table_name = 'cboe_local'");
              $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status_server',num_row_change = '$affected_row_server',date = '$date_stamp' where table_name = 'cboe_server'");
         
//    header("Location:All_task.php");     
      
?>
