<?php
$array_all_m  = array();;
$total_data = 0;
include("./db_connect.php");
//$search =  $_POST['search'];
 $con_bliss=mysqli_connect("localhost","root","","bliss");
$last_date1 = date('Y-m-d');
    $sql = "SELECT * FROM `companies` WHERE 1";   

            $result=mysqli_query($con,$sql);
            $n=mysqli_num_rows($result);
                if($n>0)
                  {
                    while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
                    {
                        if($row != null)
                        {
                            
                            $name = $row[1];
                           $d_name = $row[2];
                           $sector = $row[4];
                            $table_name = strtolower("vol_".$name);
                   $table_name = rtrim($table_name);
                    $table_name = ltrim($table_name);
                   //echo $today_date;
                    $name  = rtrim(ltrim($name));
                    $result_check = check_result($name,$last_date1,$con_bliss);
                    //echo  $name;
                    
                                    if($result_check == 0 && $result_check == null)
                                    {}
                                    else
                                    {
                                        //$array_all_m[$total_data][0] =  $name."  <span  class='small_font pull-right' style='color:rgb(132,194,37);'>(R) </span>";; //script name
                                         $sql = "SELECT * FROM `iv`   where name = '$name'  and date = (select date from `iv` order by id desc limit 1) and time = (select time from `iv` order by id desc limit 1)";    
//}// q AVG VOL >= 33 AND Crt VOL > Q avg VOL by max 2% AND (Qhigh Vol - crt vol)> (crtvol- Q low vol) AND mov >=2.5
            
            $result_scrip=mysqli_query($con,$sql);
            $n_scrip=mysqli_num_rows($result_scrip);
                if($n_scrip>0)
                  {//if($movement[0] >= 3 && $movement[1] >= 3 && $movement[2] >= 3 )
                    while($row=mysqli_fetch_row($result_scrip))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        $row[14] = date('Y-m-d',strtotime($row[14]));;
                        if($row[2] != null)
                        {   $quarter_vol = explode(" - ", $row[7]);
                            if(ABS($row[5] - $quarter_vol[0]) <= 4)
                            {
                               if (strpos($row[2], "NIFTY") !== FALSE) { 
                                    
                               }      
                              else{
                                  $array_all_m[$total_data][0] = "<span onclick='showdata2(\"$row[1]\");' name='$row[1]' >$row[1]</span>";
                                        $array_all_m[$total_data][1] = $row[2];
                                        $array_all_m[$total_data][2] = "<span >". $row[13]."</span>";
                                        $array_all_m[$total_data][3] = "<span >".$row[4] ."</span>";
                                        $array_all_m[$total_data][4] = "<span >". $row[18]."</span>";
                                        $array_all_m[$total_data][5] = "<span >". $row[19]."</span>";
                                         $array_all_m[$total_data][6] = "<span onclick='showdata_daily_vol(\"$row[1]\");' name='$row[1]' style='color: rgb(132,194,37); '>".Round($row[5],1)."</span>";
                                       
                                        $array_all_m[$total_data][7] = "<span >". $row[6] ."</span>";
                                        $array_all_m[$total_data][8] = "<span >". $row[7] ."</span>";
                                        $array_all_m[$total_data][9] = "<span >". $row[9] ."</span>";
                                        $array_all_m[$total_data][10] = "<span >". $row[10] ."</span>";
                                        $array_all_m[$total_data][11] = "<span >".$row[11] ."</span>";
                                         $array_all_m[$total_data][12] = "<span >". $row[12] ."</span>";
                                        $array_all_m[$total_data][13] = "<span >". $row[8] ."</span>";
                                        $array_all_m[$total_data][14] = "<span >". $row[15]."</span>";
                                        $array_all_m[$total_data][15] = "<span >". $row[17]."</span>";
                                        $array_all_m[$total_data][16] = "<span >". $row[3]."</span>";
                                        $array_all_m[$total_data][17] =   $total_data;
                                                $total_data = $total_data + 1; 
                              }
                            
                            $curr_time = $row[16];
                              $curr_time = date("g:i a", strtotime("$curr_time"));
                            }
                        }
                    }
                  } 
                  
               
                                        
                                        
                                        
                                    }
                                      
                       
                        }
                    }
                  }
           

                                  
               
     
 // $Script=array("ADANIPORTS","AMBUJACEM","ASIANPAINT","BAJFINANCE");
  
  

      echo json_encode(array("a" => $array_all_m, "b" => $curr_time));  //json code to encrypt
     
 // }
/*$start = microtime(true);
include 'excel_reader\excel_reader.php';       // include the class
$excel = new PhpExcelReader; 
// creates object instance of the class
 //$file_path = "07MARCH2014_0130pm.xls";

$ex_date;
ini_set('max_execution_time', 300);
 $file_path3 = "//192.168.119.24/tempBliss_192.168.105.174_spider/temp_vol";
 $file_path2 = "ACC.XLS";
 
$excel->read($file_path2);
// reads and stores the excel file data
//$sheet_name = serialize($file_path);
$count = 0;
$i=0;
      
if(isset($excel->sheets[0]))
$arr1 = $excel->sheets[0]['cells'];
else 
$arr1 = $excel->sheets[1]['cells'];

echo serialize($arr1);*/
    /*function remove_elm($arr, $key, $val, $within = FALSE) {
    foreach ($arr as $i => $array)
            if ($within && stripos($array[$key], $val) !== FALSE && (gettype($val) === gettype($array[$key])))
                unset($arr[$i]);
            elseif ($array[$key] === $val)
                unset($arr[$i]);

    return array_values($arr);
}*/
  function check_result($scrip,$last_date1,$con_bliss){
    
    //$date = date_create($last_date1);
                //echo $row[13];
                    //$expiry_day = date_format(date_add($date, date_interval_create_from_date_string($row[13].' days')), 'Y-m-d');;
               //echo serialize($expiry_day)." ".$last_date1;
    // $expiry_day = date('Y-m-d', strtotime('last thu of this month') );;
   //  date('d.m.Y H:i:s', $date);
                  $sql_earning = "SELECT * FROM `earning2` WHERE name = '$scrip' and (date >= '$last_date1' or (YEAR(date) = 2017 and MONTH(date) = 10)) ";                                     //FETCHING ALL company namre from db

                    $result_earning=mysqli_query($con_bliss,$sql_earning);
                    if($result_earning)
                    {
                        $row_of_result =  mysqli_num_rows($result_earning);
                        return $row_of_result;
                    }
                    else{
                        return null;
                    }
                    
}
?>
         