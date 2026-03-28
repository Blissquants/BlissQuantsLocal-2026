<html>
    <head>
    </head>
    <body>
<?php
include 'excel_reader\excel_reader.php';       // include the class
$excel = new PhpExcelReader; 
// creates object instance of the class
 //$file_path = "07MARCH2014_0130pm.xls";
$array_spread = array("adanipower_adaniports", "axisbank_icicibank", "hdfcbank_kotakbank", "hdfc_hdfcbank","nifty_banknifty","ongc_gail","pfc_recltd","powergrid_ntpc","relcapital_relinfra","tatamotors_tatamtrdvr");
$array_spread_name = array("Adani Power - Adani Ports", "Axis Bank - Icici Bank", "HDFC Bank - Kotak Bank", "HDFC - HDFC Bank","Nifty - Bank Nifty","ONGC - GAIL","PFC - REC Limited","PowerGrid - NTPC","Reliance capital- Reliance Infra","Tata Motors-Tata Motors (DVR)");
 //$file_path = $_FILES["files"]["name"];
$ex_date;
 ini_set('max_execution_time', 300);
 $file_path3 = "//192.168.119.24/tempBliss_192.168.105.174_spider/temp2";
 $files1 = scandir($file_path3);
 $file_path2 = "//192.168.119.24/tempBliss_192.168.105.174_spider/temp2/".$files1[2];
 print_r($files1);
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
    $con=mysql_connect("www.blissquants.com:3306","blissquants","bliss"); 
    if (mysqli_connect_errno())
    {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
    }
     else 
        {
            $sel_db =  mysql_select_db("bliss",$con);
        }
        
       //$tot_arr = intval(sizeof($searchTerm));        
          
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
        $vega = $arr1[$i][22];
        $theta = $arr1[$i][23];
        $gamma = $arr1[$i][24];
            
            if($arr1[$i][2] != "") // if vol is not zero
            {
                echo " ".$table_name." ".$date1." ".$time1."$i<br>";
                 //$result1 = mysql_query("SELECT * FROM `$table_name` WHERE date = '$date1' And time = '$time1'"); // checking value is exist or not
                     $result1 = mysql_query("SELECT * FROM `$table_name` WHERE date = '$date1'  And ( Time = '$time1' or '$volume' = (SELECT concat(volume) FROM `$table_name` where date = '$date1' ORDER BY entry_number DESC LIMIT 1 , 1 )) ORDER BY entry_number DESC LIMIT 1"); // checking value is exist or not   
                $nr =  mysql_num_rows($result1);
                       if (!$result1)
                            {
                                echo mysql_error();
                            }
                 if($nr < 1)
                    {
                        //  echo $nr." ".$table_name." ".$date1." ".$time1."$i<br>";
                        // Inserting values in in each company table
                        if($atm_vol != "0" && $delta != "0" && $delta != "1" && $delta < "0.50")
                        {
                      $rs =  mysql_query("INSERT INTO `$table_name` VALUES (DEFAULT,'$date1','$time1','$ex_date','$eq','$spot','$high','$low','$open','$close','$fifty_h','$fifty_l','$atm','$atm_price','$atm_vol','$ex_days','$volume','$delta','$vega','$theta','$gamma')");
                        }
                     //    $rs =  mysql_query("Delete from `$table_name` where date = '2015-07-27' And time = '13:00:00'");
                        if (!$rs)
                        {
                            echo mysql_error();
                        }
                    }
 //to delete    $rs =  mysql_query("Delete from `$table_name` where date = '0000-00-00'");
             //    $rs =  mysql_query("INSERT INTO $table_name VALUES ('$sheet_name[0]','','$op[12]','$op1[12]','$op1[15]','$op1[16]','$op1[17]','$op1[18]','$op1[26]','','45.2','15.0','15.2','hg')");
            //CREATE TABLE `vol_bharatforg` LIKE vol_acc; INSERT `vol_bharatforg` SELECT * FROM vol_acc;
                        
            }       
}
echo "start";
//-------local connection
$con_local=mysqli_connect("localhost","root","");
$sel_db_all =  mysqli_select_db($con_local,"bliss_vol_all");
  $sql6 = "SELECT date,time FROM `vol_nifty` order by entry_number DESC limit 1" ;                  //select db
    echo "1";
  $result6 = mysqli_query($con_local,$sql6);  
            $n6=mysqli_num_rows($result6);            
            if($n6>0)
            {echo "2";
              while($row=mysqli_fetch_row($result6))
              {
                  if($row != null)
                  {  echo "3";
                     $last_date1 =  $row[0];                //take last date of updation assuming that vol_acc table is updating properly
                     $datetime = $row[0]." ".$row[1];       //taking last date and time to variable
                     $last_time=$row[1];  
                 echo $last_time;
                  }
               }
               
            }
           
            
           $sel_db_local =  mysqli_select_db($con_local,"bliss_vol");            
             $sql_nifty = "SELECT date,time FROM `vol_nifty` order by entry_number DESC limit 1" ;                  //select db
echo "1";
  $result6 = mysqli_query($con_local,$sql_nifty);  
            $n6=mysqli_num_rows($result6);            
            if($n6>0)
            {echo "2";
              while($row=mysqli_fetch_row($result6))
              {
                  if($row != null)
                  {  echo "3";
                     $last_date2 =  $row[0];                //take last date of updation assuming that vol_acc table is updating properly
                   //  $datetime2 = $row[0]." ".$row[1];       //taking last date and time to variable
                     $last_time2=$row[1];  
            
                  }
               }
               
            }
            $sel_db_all =  mysqli_select_db($con_local,"bliss");
              $sql3 = "SELECT * FROM `iv_spread` WHERE  date = '$last_date1' and Time = '$last_time'";
            $result3 = mysqli_query($con_local,$sql3);
            $n3=mysqli_num_rows($result3);
            $sql_sudden = "SELECT * FROM `sudden_movement` WHERE  date = '$last_date2' and Time = (SELECT Time
                    FROM `sudden_movement` ORDER BY id DESC  LIMIT 0, 1)";
            $result_sudden = mysqli_query($con_local,$sql_sudden);
            $num_sudden=mysqli_num_rows($result_sudden);
           
            
             $sql_cal_spread = "SELECT * FROM `cal_spread` WHERE  date = (SELECT date
                    FROM `cal_spread` ORDER BY id DESC  LIMIT 0, 1) and Time = (SELECT Time
                    FROM `cal_spread` ORDER BY id DESC  LIMIT 0, 1)";
            $result_cal_spread = mysqli_query($con_local, $sql_cal_spread);
            $num_cal_spread=mysqli_num_rows($result_cal_spread);
            echo $num_cal_spread."gfsg";
           $script = $arr1[$i][2];
           $con=mysqli_connect("www.blissquants.com:3306","blissquants","bliss","bliss");
            if($n3 > 0)
            {                
              $total_data = 0;
              while($row=mysqli_fetch_row($result3))
              {
                  if($row != null)
                  {   // $array_all[$total_data][6] = "<img src='image/". $row[1].".jpg' alt='no img' name='$row[1]|$row[8]|$row[4]' height='15' width='20'/>";
                     /* $array_all[$total_data][3] = $row[1];
                      $array_all[$total_data][4] = */
                       $script = $row[1];
                      
                      $last_date1 = $row[2];
                     $last_time = $row[3];
                     $strike = $row[4];
                        //echo $check2;
                        $vol = $row[5];
                        $spread = $row[6];
                        $premium = $row[7];
                        $options = $row[8];
                        $spread_check_sql = mysqli_query($con,"Select script from `iv_spread`  WHERE script = '$script' and date = '$last_date1' and time = '$last_time' and options = '$options' ");
                        $num_rows = mysqli_num_rows($spread_check_sql);
                        if($num_rows<1)
                        {
                            $rs =  mysqli_query($con,"INSERT INTO `iv_spread` VALUES (DEFAULT,'$script','$last_date1','$last_time','$strike','$vol','$spread','$premium','$options')");
                           echo "insery<br>";
                        }
                      $total_data = $total_data + 1;
                  }             
                }            
            }
           
            if($num_sudden>0)
            {        
                $total_data = 0;
              while($row=mysqli_fetch_row($result_sudden))
              {   echo $num_sudden."<<<";      
                  if($row != null)
                  {   // $array_all[$total_data][6] = "<img src='image/". $row[1].".jpg' alt='no img' name='$row[1]|$row[8]|$row[4]' height='15' width='20'/>";
                    
                       $script = $row[1];
                      
                      $date = $row[2];
                     $time = $row[3];
                     $last_value = $row[4];
                        //echo $check2;
                       $previous_value = $row[5];
                      $diff = $row[6];
                      $check_exist = mysqli_query($con,"select script from `sudden_movement` where script = '$script' and date = '$date' and time = '$time'");
                               if(mysqli_num_rows($check_exist) < 1)
                               { echo "llll";
                                $rs =  mysqli_query($con,"INSERT INTO `sudden_movement` VALUES (DEFAULT,'$script','$date','$time','$last_value','$previous_value','$diff')");
                               }
                    //  echo "insertt<br>";                     
                  }             
                }            
            }
           
             if($num_cal_spread > 0)
            {
                
                $total_data = 0;
              while($row=mysqli_fetch_row($result_cal_spread))
              {
                  if($row != null)
                  {   // $array_all[$total_data][6] = "<img src='image/". $row[1].".jpg' alt='no img' name='$row[1]|$row[8]|$row[4]' height='15' width='20'/>";
                     /* $array_all[$total_data][3] = $row[1];
                      $array_all[$total_data][4] = */
                       $script = $row[1];
                      
                      $last_date1 = $row[2];
                     $last_time = $row[3];
                     $strike = $row[4];
                        //echo $check2;
                        $vol = $row[5];
                        $spread = $row[6];
                        $premium = $row[7];
                        $options = $row[8];
                        $spread_check_sql = mysqli_query($con,"Select script from `cal_spread`  WHERE script = '$script' and date = '$last_date1' and time = '$last_time' and options = '$options' ");
                        $num_rows = mysqli_num_rows($spread_check_sql);
                        if($num_rows<1)
                        {
                        $rs =  mysqli_query($con,"INSERT INTO `cal_spread` VALUES (DEFAULT,'$script','$last_date1','$last_time','$strike','$vol','$spread','$premium','$options')");
                       echo "insercal<br>";
                        }
                      $total_data = $total_data + 1;
                  }             
                }            
            }
 /*$con_local=mysql_connect("localhost","root","","bliss_vol_all");
  $sql6 = "SELECT date,time FROM `vol_nifty` order by entry_number DESC limit 1" ;                  //select db

  $result6 = mysqli_query($con,$sql6);  
            $n6=mysqli_num_rows($result6);            
            if($n6>0)
            {
              while($row=mysqli_fetch_row($result6))
              {
                  if($row != null)
                  {  
                     $last_date1 =  $row[0];                //take last date of updation assuming that vol_acc table is updating properly
                     $datetime = $row[0]." ".$row[1];       //taking last date and time to variable
                     $last_time=$row[1];  
                // echo $last_time;
                  }
               }
               
            }
 $result1 = mysqli_query("select * from  `iv_spread` where date='$last_date1' and time = '$last_time'"); // checking value is exist or not   
            
*/
 for($j = 0; $j < sizeof($array_spread); $j++)
 { 
     $table_name = "spread_".$array_spread[$j];
    $table = explode("_", $array_spread[$j]);
    $table[0] = "vol_".$table[0];
     $table[1] = "vol_".$table[1];
   
  
     $sql2 = "INSERT INTO `$table_name`( s_name, date, time, vol1, vol2, vol_difference )
    SELECT '$array_spread_name[$j]', $table[1].date, $table[1].Time, ROUND( $table[0].ATM_vol, 2 ) , ROUND( $table[1].ATM_vol, 2 ) , ROUND( $table[1].ATM_vol - $table[0].ATM_vol, 2 )
    FROM $table[1], $table[0]
    WHERE  $table[0].date = '$date1'  AND $table[0].Time = '$time1' AND $table[1].date = '$date1'  AND $table[1].Time = '$time1'";        
   $result2 = mysqli_query($con,$sql2);            
 }
   /*$sql2 = "INSERT INTO spread_relcapital_relinfra( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'Reliance capital- Reliance Infra', vol_relinfra.date, vol_relinfra.Time, ROUND( vol_relcapital.ATM_vol, 2 ) , ROUND( vol_relinfra.ATM_vol, 2 ) , ROUND( vol_relinfra.ATM_vol - vol_relcapital.ATM_vol, 2 )
FROM vol_relinfra, vol_relcapital
WHERE  vol_relcapital.date = '$date1'  AND vol_relcapital.Time = '$time1' AND vol_relinfra.date = '$date1'  AND vol_relinfra.Time = '$time1'";        
   $result2 = mysqli_query($con,$sql2);   

   $sql2 = "INSERT INTO spread_powergrid_ntpc( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'PowerGrid - NTPC', vol_ntpc.date, vol_ntpc.Time, ROUND( vol_powergrid.ATM_vol, 2 ) , ROUND( vol_ntpc.ATM_vol, 2 ) , ROUND( vol_ntpc.ATM_vol - vol_powergrid.ATM_vol, 2 )
FROM vol_ntpc, vol_powergrid
WHERE  vol_powergrid.date = '$date1'  AND vol_powergrid.Time = '$time1' AND vol_ntpc.date = '$date1'  AND vol_ntpc.Time = '$time1'";        
   $result2 = mysqli_query($con,$sql2);             
   
   $sql2 = "INSERT INTO spread_pfc_recltd( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'PFC- REC Limited', vol_recltd.date, vol_recltd.Time, ROUND( vol_pfc.ATM_vol, 2 ) , ROUND( vol_recltd.ATM_vol, 2 ) , ROUND( vol_recltd.ATM_vol - vol_pfc.ATM_vol, 2 )
FROM vol_recltd, vol_pfc
WHERE  vol_pfc.date = '$date1'  AND vol_pfc.Time = '$time1' AND vol_recltd.date = '$date1'  AND vol_recltd.Time = '$time1'";        
   $result2 = mysqli_query($con,$sql2); 
   
   $sql2 = "INSERT INTO spread_ongc_gail( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'ONGC - GAIL', vol_gail.date, vol_gail.Time, ROUND( vol_ongc.ATM_vol, 2 ) , ROUND( vol_gail.ATM_vol, 2 ) , ROUND( vol_gail.ATM_vol - vol_ongc.ATM_vol, 2 )
FROM vol_gail, vol_ongc
WHERE  vol_ongc.date = '$date1'  AND vol_ongc.Time = '$time1' AND vol_gail.date = '$date1'  AND vol_gail.Time = '$time1'";        
   $result2 = mysqli_query($con,$sql2); 
   
   $sql2 = "INSERT INTO spread_nifty_banknifty( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'Nifty - Bank Nifty', vol_banknifty.date, vol_banknifty.Time, ROUND( vol_nifty.ATM_vol, 2 ) , ROUND( vol_banknifty.ATM_vol, 2 ) , ROUND( vol_banknifty.ATM_vol - vol_nifty.ATM_vol, 2 )
FROM vol_banknifty, vol_nifty
WHERE  vol_nifty.date = '$date1'  AND vol_nifty.Time = '$time1' AND vol_banknifty.date = '$date1'  AND vol_banknifty.Time = '$time1'";        
   $result2 = mysqli_query($con,$sql2); 
   
   $sql2 = "INSERT INTO spread_hdfc_hdfcbank( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'HDFC - HDFC Bank', vol_hdfcbank.date, vol_hdfcbank.Time, ROUND( vol_hdfc.ATM_vol, 2 ) , ROUND( vol_hdfcbank.ATM_vol, 2 ) , ROUND( vol_hdfcbank.ATM_vol - vol_hdfc.ATM_vol, 2 )
FROM vol_hdfcbank, vol_hdfc
WHERE  vol_hdfc.date = '$date1'  AND vol_hdfc.Time = '$time1' AND vol_hdfcbank.date = '$date1'  AND vol_hdfcbank.Time = '$time1' ";        
   $result2 = mysqli_query($con,$sql2);            
   
   $sql2 = "INSERT INTO spread_hdfcbank_kotakbank( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'HDFC Bank - Kotak Bank', vol_kotakbank.date, vol_kotakbank.Time, ROUND( vol_hdfcbank.ATM_vol, 2 ) , ROUND( vol_kotakbank.ATM_vol, 2 ) , ROUND( vol_kotakbank.ATM_vol - vol_hdfcbank.ATM_vol, 2 )
FROM vol_kotakbank, vol_hdfcbank
WHERE  vol_hdfcbank.date = '$date1'  AND vol_hdfcbank.Time = '$time1' AND vol_kotakbank.date = '$date1'  AND vol_kotakbank.Time = '$time1'";        
   $result2 = mysqli_query($con,$sql2);  
   
   $sql2 = "INSERT INTO spread_axisbank_icicibank( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'Axis Bank - Icici Bank', vol_icicibank.date, vol_icicibank.Time, ROUND( vol_axisbank.ATM_vol, 2 ) , ROUND( vol_icicibank.ATM_vol, 2 ) , ROUND( vol_icicibank.ATM_vol - vol_axisbank.ATM_vol, 2 )
FROM vol_icicibank, vol_axisbank
WHERE  vol_axisbank.date = '$date1'  AND vol_axisbank.Time = '$time1' AND vol_icicibank.date = '$date1'  AND vol_icicibank.Time = '$time1'";        
   $result2 = mysqli_query($con,$sql2);   
   
   $sql2 = "INSERT INTO spread_adanipower_adaniports( s_name, date, time, vol1, vol2, vol_difference )
SELECT 'Adani Power - Adani Ports', vol_adaniports.date, vol_adaniports.Time, ROUND( vol_adanipower.ATM_vol, 2 ) , ROUND( vol_adaniports.ATM_vol, 2 ) , ROUND( vol_adaniports.ATM_vol - vol_adanipower.ATM_vol, 2 )
FROM vol_adaniports, vol_adanipower
WHERE  vol_adanipower.date = '$date1'  AND vol_adanipower.Time = '$time1' AND vol_adaniports.date = '$date1'  AND vol_adaniports.Time = '$time1'";        
   $result2 = mysqli_query($con,$sql2); */
               if($rs)
                        {
                         echo " <script type='text/javascript'> alert('You are successfully entered!!');</script>";
                        }
                    else
                        {
                          echo " <script type='text/javascript'> alert('Error!!');</script>";
                        } 
                        mysqli_close($con);
                         mysqli_close($con_local);
copy($file_path2, 'D:/DontChange/vol_temp2/'.$files1[2]);
unlink($file_path2);
//echo " <script type='text/javascript'> window.location = 'excel_upload.php'</script>";*/
?>