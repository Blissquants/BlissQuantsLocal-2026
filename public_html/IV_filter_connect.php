<?php
$array_all_m  = array();;
$total_data = 0;
include("./db_connect.php");
$search =  $_POST['search'];
//$search = "IRB";
    if($search == "")
    $sql = "SELECT * FROM `iv`   where  date = (select date from `iv` order by id desc limit 1) and time = (select time from `iv` order by id desc limit 1) and  (Quarter_Avg_iv - yesterday_iv) <= 5 and  (Quarter_Avg_iv - yesterday_iv) > 0  order by sector ASC";    
     else {
      $sql = "SELECT * FROM `iv`   where name like '$search%' and  date = (select date from `iv` order by id desc limit 1) and time = (select time from `iv` order by id desc limit 1) and  (Quarter_Avg_iv - yesterday_iv) <= 5 and  (Quarter_Avg_iv - yesterday_iv) > 0  order by sector ASC";
    }
            //CRT VOL < q AVG vOL BY MAX 2% And average of movement ( three months avg ) should < = 2 AND (current vol - quarter lower vo) > (q high vol - c vol) 

            $result_scrip=mysqli_query($con,$sql);
            $n_scrip=mysqli_num_rows($result_scrip);
                if($n_scrip>0)
                  {
                    while($row=mysqli_fetch_row($result_scrip))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row[2] != null)
                        {//echo serialize($row);
                            $movement = explode(" - ", $row[4]);
                            $average_mov = array_sum($movement) / count($movement);
                            if($average_mov  <= 2.5)
                            {
                                $quarter_maxmin = explode(" - ", $row[7]);
                               if(($row[5] - $quarter_maxmin[0]) >= 2)//($quarter_maxmin[1] - $row[5])
                               {//echo serialize($row);
                                $row[14] = date('d M Y', strtotime($row[14]));;
                             
                               if (strpos($row[2], "NIFTY") !== FALSE) { 
                                     $row[2] = str_replace('(NIFTY 50)', '',$row[2]);
                                     
                                         $array_all_m[$total_data][0] = "<span onclick='showdata2(\"$row[1]\");' name='$row[1]' style='color: rgb(132,194,37); '>$row[1]</span>";
                                        $array_all_m[$total_data][1] = "<span style='color: rgb(132,194,37);'>". $row[2]."</span>";
                                       
                                        $array_all_m[$total_data][2] = "<span style='color: rgb(132,194,37);'>". $row[13]."</span>";
                                        $array_all_m[$total_data][3] = "<span style='color: rgb(132,194,37);'>".$row[4] ."</span>";
                                        $array_all_m[$total_data][4] = "<span style='color: rgb(132,194,37);'>". $row[18]."</span>";
                                        $array_all_m[$total_data][5] = "<span style='color: rgb(132,194,37);'>". $row[19]."</span>";
                                         $array_all_m[$total_data][6] = "<span onclick='showdata_daily_vol(\"$row[1]\");' name='$row[1]' style='color: rgb(132,194,37); '>".Round($row[5],1)."</span>";
                                       
                                        $array_all_m[$total_data][7] = "<span style='color: rgb(132,194,37);'>". $row[6] ."</span>";
                                        $array_all_m[$total_data][8] = "<span style='color: rgb(132,194,37);'>". $row[7] ."</span>";
                                        $array_all_m[$total_data][9] = "<span style='color: rgb(132,194,37);'>". $row[9] ."</span>";
                                        $array_all_m[$total_data][10] = "<span style='color: rgb(132,194,37);'>". $row[10] ."</span>";
                                        $array_all_m[$total_data][11] = "<span style='color: rgb(132,194,37);'>".$row[11] ."</span>";
                                        $array_all_m[$total_data][12] = "<span style='color: rgb(132,194,37);'>". $row[12] ."</span>";
                                        $array_all_m[$total_data][13] = "<span style='color: rgb(132,194,37);'>". $row[8] ."</span>";
                                        $array_all_m[$total_data][14] = "<span style='color: rgb(132,194,37);'>". $row[15]."</span>";
                                        $array_all_m[$total_data][15] = "<span style='color: rgb(132,194,37);'>". $row[17]."</span>";
                                        $array_all_m[$total_data][16] = "<span style='color: rgb(132,194,37);'>". $row[3]."</span>";
                                        $array_all_m[$total_data][17] =   $total_data;
                                                $total_data = $total_data + 1; 
                               }      
                             /* else{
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
                              }*/
                              }
                            }
                          //   echo "<tr><td>". $row[1]."</td><td>". $row[2]."</td><td>". $row[11]."</td><td>". $row[3]."</td><td>".$row[4]."</td><td>".$row[7]."</td><td>".$row[8]."</td><td>".$row[9]."</td><td>".$row[10]."</td></tr>";
                        }
                         $curr_time = $row[16];
                    }
                  }
        /*         if($search == "")
    $sql = "SELECT * FROM `iv`   where sector not like '%nifty%' and date = (select date from `iv` order by id desc limit 1) and time = (select time from `iv` order by id desc limit 1)  and  ((ABS(yesterday_iv - Quarter_Avg_iv) <= 2  and  yesterday_iv >= 34) ||  (Quarter_Avg_iv - yesterday_iv) >= 4) order by sector ASC";    
            else {
      $sql = "SELECT * FROM `iv`   where name like '$search%' and sector not like '%nifty%' and date = (select date from `iv` order by id desc limit 1) and time = (select time from `iv` order by id desc limit 1)  and  ((ABS(yesterday_iv - Quarter_Avg_iv) <= 2  and  yesterday_iv >= 34) ||  (Quarter_Avg_iv - yesterday_iv) >= 4) order by sector ASC";    
}
            
            $result_scrip=mysqli_query($con,$sql);
            $n_scrip=mysqli_num_rows($result_scrip);
                if($n_scrip>0)
                  {
                    while($row=mysqli_fetch_row($result_scrip))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row[2] != null)
                        {//echo serialize($row);
                          $row[14] = date('d M Y', strtotime('-3 days', strtotime($row[14])));;
                             
                 
                                   
                                         
                                  $array_all_m[$total_data][0] = "<span onclick='showdata2(\"$row[1]\");' name='$row[1]' >$row[1]</span>";
                                        $array_all_m[$total_data][1] = $row[2];
                                        $array_all_m[$total_data][2] = "<span >". $row[3]."</span>";
                                        $array_all_m[$total_data][3] = "<span >".$row[4] ."</span>";
                                        $array_all_m[$total_data][4] = "<span onclick='showdata_daily_vol(\"$row[1]\");' name='$row[1]' style='color: rgb(132,194,37); '>".Round($row[5],1)."</span>";
                                        $array_all_m[$total_data][5] = "<span >". $row[17]."</span>";
                                        $array_all_m[$total_data][6] = "<span >". $row[18]."</span>";
                                        $array_all_m[$total_data][7] = "<span >". $row[6] ."</span>";
                                        $array_all_m[$total_data][8] = "<span >". $row[7] ."</span>";
                                        $array_all_m[$total_data][9] = "<span >". $row[9] ."</span>";
                                        $array_all_m[$total_data][10] = "<span >". $row[10] ."</span>";
                                        $array_all_m[$total_data][11] = "<span >".$row[11] ."</span>";
                                        $array_all_m[$total_data][12] = "<span >". $row[8] ."</span>";
                                        $array_all_m[$total_data][13] = "<span >". $row[14]."</span>";
                                        $array_all_m[$total_data][14] = "<span >". $row[12]."</span>";
                                        $array_all_m[$total_data][15] = "<span >". $row[16]."</span>";
                                         $array_all_m[$total_data][16] =   $total_data;
                             
                              $total_data = $total_data + 1; 
                          //   echo "<tr><td>". $row[1]."</td><td>". $row[2]."</td><td>". $row[11]."</td><td>". $row[3]."</td><td>".$row[4]."</td><td>".$row[7]."</td><td>".$row[8]."</td><td>".$row[9]."</td><td>".$row[10]."</td></tr>";
                        }
                         $curr_time = $row[15];
                    }
                  } 
                  */
                 $curr_time = date("g:i a", strtotime("$curr_time"));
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
  function variance_sample ($a)
{
  //variable and initializations
  $the_variance = 0.0;
  $the_mean = 0.0;
  $the_array_sum = array_sum($a); //sum the elements
  $number_elements = count($a); //count the number of elements

  //calculate the mean
  $the_mean = $the_array_sum / $number_elements;

  //calculate the variance
  for ($i = 0; $i < $number_elements; $i++)
  {
    //sum the array
    $the_variance = $the_variance + ($a[$i] - $the_mean) * ($a[$i] - $the_mean);
  }

  $the_variance = $the_variance / ($number_elements - 1.0);

  //return the variance
  return $the_variance;
}
   function getCovariance( $valuesA, $valuesB )
{
  $countA = count($valuesA);
  $countB = count($valuesB);
  if ( $countA != $countB ) {
    trigger_error( 'Arrays with different sizes: countA='. $countA .', countB='. $countB, E_USER_WARNING );
    return false;
  }

  if ( $countA < 0 ) {
    trigger_error( 'Empty arrays', E_USER_WARNING );
    return false;
  }

  // Use library function if available
  if ( function_exists( 'stats_covariance' ) ) {
    return stats_covariance( $valuesA, $valuesB );
  }

  $meanA = array_sum( $valuesA ) / floatval( $countA );
  $meanB = array_sum( $valuesB ) / floatval( $countB );
  $add = 0.0;

  for ( $pos = 0; $pos < $countA; $pos++ ) {
    $valueA = $valuesA[ $pos ];
    if ( ! is_numeric( $valueA ) ) {
      trigger_error( 'Not numerical value in array A at position '. $pos .', value='. $valueA, E_USER_WARNING );
      return false;
    }

    $valueB = $valuesB[ $pos ];
    if ( ! is_numeric( $valueB ) ) {
      trigger_error( 'Not numerical value in array B at position '. $pos .', value='. $valueB, E_USER_WARNING );
      return false;
    }

    $difA = $valueA - $meanA;
    $difB = $valueB - $meanB;
    $add += ( $difA * $difB );
  } // for

  return $add / floatval( $countA );
}
?>
         