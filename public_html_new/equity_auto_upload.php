<html>
    <head>
    </head>
    <body>
<?php
$start = microtime(true);
include 'excel_reader\excel_reader.php';       // include the class
$excel = new PhpExcelReader; 

$ex_date;
 ini_set('max_execution_time', 300);
 $file_path3 = "//192.168.119.24/tempBliss_192.168.105.174_spider/temp_sudden";
 $files1 = scandir($file_path3);
 $file_path2 = "//192.168.119.24/tempBliss_192.168.105.174_spider/temp_sudden/".$files1[2];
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
    $con=mysqli_connect("localhost","root",""); 
    if (mysqli_connect_errno())
    {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
    }
     else 
        {
            $sel_db =  mysqli_select_db($con,"bliss");
        }
      //  $con_bliss=mysqli_connect("localhost","root","","bliss"); 
            // $sel_db =  mysqli_select_db($con,"bliss");
            
        
       //$tot_arr = intval(sizeof($searchTerm));        
      $table_name = strtolower("equity_data");    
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
        /*select sudden movement*/
       $sudden_arr[][]=0;
             $scrip = $arr1[$i][2];
             $sudden = mysqli_query($con,"SELECT date,time,equity FROM  `equity_data` where name = '$scrip' ORDER BY entry_number DESC LIMIT 0 , 2"); // checking value is exist or not
                       $nr =  mysqli_num_rows($sudden);
                       //echo " 1 <br>";
                       if (!$sudden)
                            {
                                echo mysqli_error();
                            }
                           $sudden_row = 0; 
                       while($row=mysqli_fetch_row($sudden))
                        {//echo $row[2]."<br>";
                            if($row != null)
                            {  

                                $sudden_arr[$sudden_row][0] = $row[0];
                                $sudden_arr[$sudden_row][1] = $row[1];
                                $sudden_arr[$sudden_row][2] = $row[2];
                             //   $sudden_arr[$sudden_row][3] = $row[3];
                               
                                $sudden_row = $sudden_row + 1;
                            }
                            else
                            {
                                break;
                            }
                        }
                        // echo " 2 <br>";
                        if($sudden_arr[0][2] > 0)
                        { //echo " 3 <br>";
                            $sudden_movement = ($sudden_arr[0][2] - $sudden_arr[1][2])*100/$sudden_arr[0][2];
                        //   echo $sudden_movement;
                            if(ABS($sudden_movement) > 0.5)
                            { //echo " 4 <br>";
                               
                            $date = $sudden_arr[0][0];
                            $time = $sudden_arr[0][1];
                             $date2 = $sudden_arr[1][0];
                             $time1 = strtotime($sudden_arr[0][1]);
                            $time2 = strtotime($sudden_arr[1][1]);
                            $time_diff = $time1 - $time2;
                            $last_value = $sudden_arr[1][2];
                            $previous_value = $sudden_arr[0][2];
                            $diff = round($sudden_movement, 2);
                               // echo $time_diff."------------<br>";
                               $check_exist = mysqli_query($con,"select script from `sudden_movement` where script = '$scrip' and date = '$date' and time = '$time'");
                               if(mysqli_num_rows($check_exist) < 1 && $date == $date2 && $time_diff < 500)
                               {// echo " 5 <br>";
                                    $rs =  mysqli_query($con,"INSERT INTO `sudden_movement` VALUES (DEFAULT,'$scrip','$date','$time','$last_value','$previous_value','$diff')");
                                    if(!$rs)
                                    {
                                        echo mysqli_errno($con);
                                    }
                                    
                               }
                            }
                        }
        
        $UNIX_DATE = ($arr1[$i][3] - 25569) * 86400;
        $date1 = gmdate("Y-m-d", $UNIX_DATE);
        $scrip_name = $arr1[$i][2];
        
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
       
        $ex_days = $arr1[$i][14];
       
        $volume = $arr1[$i][15];
       
            
            if($arr1[$i][2] != "") // if vol is not zero
            {
                echo " ".$table_name." ".$date1." ".$time1."$i<br>";
    //                select name from `equity_data` where name = 'zeel' and date = '2016-08-29' and '1664.86' = (SELECT concat(volume) FROM `equity_data` where name = 'zeel' and date = '2016-08-29' ORDER BY entry_number DESC LIMIT 1 )
            /*    $check_exist = mysqli_query($con,"select name from `$table_name` where name = '$scrip_name' and date = '$date1' and '$volume' = (SELECT concat(volume) FROM `$table_name` where name = '$scrip_name' and date = '$date1' ORDER BY entry_number DESC LIMIT 1 )");
                               if(mysqli_num_rows($check_exist) < 1)
                               { */
                     $rs =  mysqli_query($con,"INSERT INTO `$table_name` VALUES (DEFAULT,'$scrip_name','$date1','$time1','$ex_date','$eq','$spot','$high','$low','$open','$close','$fifty_h','$fifty_l','$ex_days','$volume')");
                 if (!$rs)
                        {
                            echo mysqli_error($con);
                        }
                               //}
                     
                    }
                     
            }
       
 
  copy($file_path2, 'D:/DontChange/vol_temp_sudden/'.$files1[2]);
unlink($file_path2);
$time_elapsed_secs = microtime(true) - $start;
echo "<br>".$time_elapsed_secs;
//echo " <script type='text/javascript'> window.location = 'excel_upload.php'</script>";*/
?>