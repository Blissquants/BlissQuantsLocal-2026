<?php
include 'excel_reader\excel_reader.php';       // include the class
$excel = new PhpExcelReader; 
// creates object instance of the class
 //$file_path = "07MARCH2014_0130pm.xls";
//$array_spread = array("adanipower_adaniports", "axisbank_icicibank", "hdfcbank_kotakbank", "hdfc_hdfcbank","nifty_banknifty","ongc_gail","pfc_recltd","powergrid_ntpc","relcapital_relinfra","tatamotors_tatamtrdvr");
//$array_spread_name = array("Adani Power - Adani Ports", "Axis Bank - Icici Bank", "HDFC Bank - Kotak Bank", "HDFC - HDFC Bank","Nifty - Bank Nifty","ONGC - GAIL","PFC - REC Limited","PowerGrid - NTPC","Reliance capital- Reliance Infra","Tata Motors-Tata Motors (DVR)");
 //$file_path = $_FILES["files"]["name"];
$ex_date;
 ini_set('max_execution_time', 300);
 $file_path3 = "//192.168.119.24/tempBliss_192.168.105.174_spider/temp_far";
 $files1 = scandir($file_path3);
  print_r($files1);
 $file_path2 = "//192.168.119.24/tempBliss_192.168.105.174_spider/temp_far/".$files1[2];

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
echo serialize(sizeof($arr1[2]));
$comp_number = 0;
    $con=mysqli_connect("localhost","root","","bliss_vol_far"); 
    $con_all=mysqli_connect("localhost","root","","bliss_vol_all"); 
        $con_bliss=mysqli_connect("localhost","root","","bliss"); 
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
         if (!isset($arr1[$i][22]))
        {
            $arr1[$i][22] = "0";
        
        }
         if (!isset($arr1[$i][24]))
        {
            $arr1[$i][23] = "0";
        
        }
         if (!isset($arr1[$i][23]))
        {
            $arr1[$i][24] = "0";
        
        }
        $table_name = strtolower("vol_".$arr1[$i][2]);
        $UNIX_DATE = ($arr1[$i][3] - 25569) * 86400;
        $date1 = gmdate("Y-m-d", $UNIX_DATE);
        echo $date1."--------<<br>";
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
            {
                echo " ".$table_name." ".$date1." ".$time1.$option." ".$i."<br><br>";
                 $result1 = mysqli_query($con,"SELECT * FROM `$table_name` WHERE date = '$date1'  And ATM = '$atm' And options = '$option' And ( Time = '$time1' or '$volume' = (SELECT concat(volume) FROM `$table_name` where date = '$date1' And ATM = '$atm' And options = '$option' ORDER BY entry_number DESC LIMIT 1 )) ORDER BY entry_number DESC LIMIT 1"); // checking value is exist or not
                       $nr =  mysqli_num_rows($result1);
                       if (!$result1)
                            {
                                echo mysql_error();
                            }
                 if($nr < 1)
                    {
                       
                        if($atm_vol > 0 && $delta > 0 && $delta < 1)
                        {echo "hello";
                              $rs =  mysqli_query($con,"INSERT INTO `$table_name` VALUES (DEFAULT,'$date1','$time1','$ex_date','$eq','$spot','$high','$low','$open','$close','$fifty_h','$fifty_l','$atm','$atm_price','$atm_vol','$ex_days','$volume','$delta','$option','$vega','$theta','$gamma')");
                            
                              if($delta > 0.30 && $delta < 0.51)
                              {
                                 $result_current = mysqli_query($con_all,"SELECT ATM,ATM_vol,ATM_price,options FROM `$table_name` WHERE date = '$date1'  And ATM = '$atm' And options = '$option' ORDER BY entry_number DESC LIMIT 1"); // checking value is exist or not
                           
                            
                                      $n3=mysqli_num_rows($result_current);
                                      //echo $n3;
                                      if($n3>0)
                                      {
                                        while($row=mysqli_fetch_row($result_current))
                                        {   
                                            $scrip = $arr1[$i][2];
                                            $strike = $row[0]." - ".$atm;
                                            $vol = $row[1]." - ".$atm_vol;
                                            $spread = $row[1] - $atm_vol;
                                            $premium = $row[2]." - ".$atm_price;
                                            $options = $row[3]." - ".$option;
                                            echo $strike." ".$vol." ".$spread." ".$premium." ".$options;
                                            
                                            $rs =  mysqli_query($con_bliss,"INSERT INTO `cal_spread` VALUES (DEFAULT,'$scrip','$date1','$time1','$strike','$vol','$spread','$premium','$options') ");
                                                     
                                        }
                                        
                                    }
                              
                              }
                              
                        }
                        if (!$rs)
                        {
                            echo mysql_error();
                        }
                    }
                    
            }       
}

error_reporting(0);                                 //mysql_num_rows is showing error so this will not display any error
ini_set('display_errors', 0);


$total_data = 0;
$array_all = array(array());
$array2 = (array) null;
$array3 = (array) null;
 
      copy($file_path2, 'D:/DontChange/vol_all_far/'.$files1[2]);
unlink($file_path2);
echo "yess";
 

?>