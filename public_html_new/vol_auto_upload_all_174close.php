<?php
$start = microtime(true);
include 'excel_reader\excel_reader.php';       // include the class
$excel = new PhpExcelReader; 
// creates object instance of the class
 //$file_path = "07MARCH2014_0130pm.xls";
//$array_spread = array("adanipower_adaniports", "axisbank_icicibank", "hdfcbank_kotakbank", "hdfc_hdfcbank","nifty_banknifty","ongc_gail","pfc_recltd","powergrid_ntpc","relcapital_relinfra","tatamotors_tatamtrdvr");
//$array_spread_name = array("Adani Power - Adani Ports", "Axis Bank - Icici Bank", "HDFC Bank - Kotak Bank", "HDFC - HDFC Bank","Nifty - Bank Nifty","ONGC - GAIL","PFC - REC Limited","PowerGrid - NTPC","Reliance capital- Reliance Infra","Tata Motors-Tata Motors (DVR)");
 //$file_path = $_FILES["files"]["name"];
$ex_date;
 ini_set('max_execution_time', 300);
 $file_path3 = "//192.168.119.24/tempBliss_192.168.105.174_spider/option bhavcopy";
 $files1 = scandir($file_path3);
  print_r($files1);
 $file_path2 = "//192.168.119.24/tempBliss_192.168.105.174_spider/option bhavcopy/".$files1[2];

$excel->read($file_path2);
// reads and stores the excel file data
//$sheet_name = serialize($file_path);
$count = 0;
$i=0;
      
if(isset($excel->sheets[0]))
$arr1 = $excel->sheets[0]['cells'];
else 
$arr1 = $excel->sheets[1]['cells'];

echo serialize($arr1);
//echo serialize(sizeof($arr1[2]));
$comp_number = 0;   
 ini_set('max_execution_time', 300);
$con=mysqli_connect("localhost","root","","bliss_vol_all"); 
    if (mysqli_connect_errno())
    {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
    }
    $con_local=mysqli_connect("localhost","root","","bliss"); 
    
    
    $time_start = microtime_float();
         
for($i=2;$i<sizeof($arr1) + 1 ;$i++)
{    
        if (!isset($arr1[$i][2]))
        {
            $arr1[$i][2] = "";
        
        }
        if (!isset($arr1[$i][3]))
        {
            $arr1[$i][3] = "0000-00-00";
        
        }
        if (!isset($arr1[$i][4]))
        {
            $arr1[$i][4] = "00:00:00";
        
        }
        if (!isset($arr1[$i][5]))
        {
            $arr1[$i][5] = "";
        
        }
        if (!isset($arr1[$i][6]))
        {
            $arr1[$i][6] = "0";
        
        }
        if (!isset($arr1[$i][7]))
        {
            $arr1[$i][7] = "0";
        
        }
        if (!isset($arr1[$i][8]))
        {
            $arr1[$i][8] = "0";
        
        }
       if (!isset($arr1[$i][9]))
        {
            $arr1[$i][9] = "0";
        
        }
       if (!isset($arr1[$i][10]))
        {
            $arr1[$i][10] = "0";
        
        }
        if (!isset($arr1[$i][11]))
        {
            $arr1[$i][11] = "0";
        
        }
        if (!isset($arr1[$i][12]))
        {
            $arr1[$i][12] = "0";
        
        }
        if (!isset($arr1[$i][13]))
        {
            $arr1[$i][13] = "0";            
        }
        if (!isset($arr1[$i][14]))
        {
            $arr1[$i][14] = "0";
            
        }
        if (!isset($arr1[$i][15]))
        {
            $arr1[$i][15] = "0";
        
        }
        if (!isset($arr1[$i][16]))
        {
            $arr1[$i][16] = "0";
        
        }
        if (!isset($arr1[$i][17]))
        {
            $arr1[$i][17] = "0";
        
        }
        if (!isset($arr1[$i][17]))
        {
            $arr1[$i][17] = "0";
        
        }
        if (!isset($arr1[$i][17]))
        {
            $arr1[$i][17] = "0";
        
        }       
         if (!isset($arr1[$i][18]))
        {
            $arr1[$i][18] = "0";
        
        }
         if (!isset($arr1[$i][22]))
        {
            $arr1[$i][22] = "0";
        
        }
         if (!isset($arr1[$i][23]))
        {
            $arr1[$i][23] = "0";
        
        }
         if (!isset($arr1[$i][24]))
        {
            $arr1[$i][24] = "0";
        
        }
        $table_name = strtolower("vol_".$arr1[$i][2]);
        $UNIX_DATE = ($arr1[$i][3] - 25569) * 86400;
        $date1 = gmdate("Y-m-d", $UNIX_DATE);
        
        $time1 = date('H:i:s',  strtotime($arr1[$i][4]));
        $ex_date = $arr1[$i][5];
        $eq = $arr1[$i][6];
        $spot = $arr1[$i][7];
        $high = $arr1[$i][8];
        $low = $arr1[$i][9];
        $open = $arr1[$i][10];
        $close= $arr1[$i][11];
        $fifty_h = $arr1[$i][12];
        $fifty_l = $arr1[$i][13];
        $atm = $arr1[$i][14];
        $atm_price = $arr1[$i][15];
        $atm_vol = $arr1[$i][16];
        $ex_days = $arr1[$i][17];
        $delta = $arr1[$i][18];
        $volume = $arr1[$i][19];
        $option = $arr1[$i][20];
         $vega = $arr1[$i][22];
        $theta = $arr1[$i][23];
        $gamma = $arr1[$i][24];
        if($option == "PE")
        {
             $delta = abs($delta);
        }
            
            if($arr1[$i][2] != "") // if vol is not zero
            { //$check_volume = mysqli_query($con,"SELECT concat(volume) FROM `$table_name` where date = '$date1' And ATM = '$atm' And options = '$option' and volume = '$volume' ORDER BY entry_number DESC LIMIT 1");
               // $n_volume = mysqli_num_rows($result1);
                // echo " ".$table_name." ".$date1." ".$time1." ".$option." ".$i." ".$atm."<br><br>";
               
                        //  echo $nr." ".$table_name." ".$date1." ".$time1."$i<br>";
                        // Inserting values in in each company table
                   //  echo "yesss".$delta."  ".$table_name."<br><br>";
                    //  echo " ".$table_name." ".$date1." ".$time1.$option."<br><br>";
                        if($atm_vol > 0 && $delta > 0 && $delta < 1 && $delta !== 1)
                        {
                              $rs =  mysqli_query($con,"INSERT INTO `$table_name` VALUES (DEFAULT,'$date1','$time1','$ex_date','$eq','$spot','$high','$low','$open','$close','$fifty_h','$fifty_l','$atm','$atm_price','$atm_vol','$ex_days','$volume','$delta','$option','$vega','$theta','$gamma')");
                        }
                     //    $rs =  mysql_query("Delete from `$table_name` where date = '2015-07-27' And time = '13:00:00'");
                        if (!$rs)
                        {
                            echo mysql_error();
                        }
                  
 //to delete    $rs =  mysql_query("Delete from `$table_name` where date = '0000-00-00'");
             //    $rs =  mysql_query("INSERT INTO $table_name VALUES ('$sheet_name[0]','','$op[12]','$op1[12]','$op1[15]','$op1[16]','$op1[17]','$op1[18]','$op1[26]','','45.2','15.0','15.2','hg')");
            //CREATE TABLE `vol_bharatforg` LIKE vol_acc; INSERT `vol_bharatforg` SELECT * FROM vol_acc;
                        
            }       
}
 $time_end = microtime_float();
$time = $time_end - $time_start;
echo $time;
//include 'db_connect_vol_all.php';
/*error_reporting(0);                                 //mysql_num_rows is showing error so this will not display any error
ini_set('display_errors', 0);
copy($file_path2, 'D:/DontChange/vol_all/'.$files1[2]);
unlink($file_path2);*/

    

?>