<?php 
//require 'db_connect_vol.php';
//$date1 = "2016-08-29";
$con=mysqli_connect("localhost","root","","bliss_vol_nse"); 
$dat1 =  $_POST["ar_data"];
//$date1 = $dat1["date1"];
$c_name2 = $dat1["c_name2"];
$today_date = date("Y-m-d");
 /*$curr_month = date('m', strtotime($today));;
 $quarter_num = array(01,04,07,10);//start month of quarter
$curr_month = date('m');;//current month
$firstmonth_quarter = closestnumber($curr_month,$quarter_num);//get nearest less number in array
$start_date =  "2017-".$firstmonth_quarter."-01";
$firstmonth_pre_quarter = closestnumber($firstmonth_quarter - 1,$quarter_num);
$pre_start_date =  "2017-".$firstmonth_pre_quarter."-01";
$pre_end_date =  "2017-".$firstmonth_quarter."-01";*/

//$current_time = strtotime(date("h:i:sa"));
//$c_name2 = "BEL";
//$pieces = explode("/", $date1);
//echo "<script>alert('dfsfsdf');</script>";+
 /*$sql_movement = "Select AVG(curr.mn),AVG(pre.mn),AVG(lasts.mn) from (SELECT ATM_vol as mn FROM `$c_name2` WHERE date between '$start_date' and '$today_date') curr,(SELECT ATM_vol as mn FROM `$c_name2` "
                           . "WHERE date between '$pre_month_first' and '$pre_month_last') pre,(SELECT ATM_vol as mn FROM `$c_name2` WHERE date between '$last_month_first' and '$last_month_last') lasts"; 
            $result_movement=mysqli_query($con_historical,$sql_movement);
            $n_movement=mysqli_num_rows($result_movement);
                if($n_movement>0)
                  {
                    while($row=mysqli_fetch_row($result_movement))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row != null)
                        {//echo serialize($row);
                              $last_mov = Round($row[2] ,1);      
                               $pre_q_mov = Round($row[1] ,1);
                                 $this_q_mov =Round($row[0] ,1);
                                   echo ABS($this_q_mov)." - ".ABS($pre_q_mov)." - ".ABS($last_mov);
                        }
                    }
                  }*/
                
                  
    $con_historical=mysqli_connect("192.168.119.24","root","","bliss_historical");
            $table_name = strtolower("vol_".$c_name2);
             $table_name = rtrim($table_name);
            $sql = "SELECT entry_number,date,ATM_vol,Time,days_of_expire,ROUND(delta,2),ATM,ATM_price,spot,t2.xs, t2.ns from `$table_name` t1 JOIN (SELECT MAX(entry_number) as mx_et,MAX(SPOT) as xs,MIN(SPOT) as ns FROM `$table_name` GROUP BY date) t2 ON t1.entry_number = t2.mx_et "
                    . "WHERE date between '2017-01-01' and '$today_date' and ATM_vol > 0 and ABS(delta - 0) > 0.0001 and delta < 1 and  days_of_expire > 4 group by date ORDER BY `t1`.`date` ASC";
            $result=mysqli_query($con,$sql);
            $n=mysqli_num_rows($result);
            $j=0;
            
                if($n>0)
                  {
                    while($row=mysqli_fetch_row($result))
                    {
                    if($row != null)
                        {
                            if($row[1] > 5 && $row[1] != "50.0")
                            {
                               
                                    $array2[] = $row[1];
                                    
                                    if( $row[1])
                                    {
                                        $array2[] = Round($row[2],1);
                                      /*  if($row[10] > 0 && $row[9] > 0)
                                        {
                                                $max = $row[9] -  $row[10];
                                                if($max > 0)
                                                {
                                                     $array2[] =  $max;
                                                }
                                                else{
                                                     $array2[] =  0;
                                                }
                                        }
                                        else
                                        $array2[] =  0; */
                                        $curr_month = date('m', strtotime( $row[1]));;
 $quarter_num = array(01,04,07,10);//start month of quarter

$firstmonth_quarter = closestnumber($curr_month,$quarter_num);//get nearest less number in array
$pre_start_date =  "2017-".$firstmonth_quarter."-01";

$pre_end_date =  "2017-".($firstmonth_quarter+2)."-30";
if($curr_month == 01)
{
    $pre_start_date =  "2017-10-01";
    $pre_end_date = $today_date;
}

//$pre_end_date =  $today_date;

                                 $sql_result_vol = "SELECT AVG(ATM_vol) FROM `$table_name` WHERE date > '$pre_start_date' and date < '$pre_end_date' and days_of_expire > 4";
                    
                                    $result_result_vol=mysqli_query($con,$sql_result_vol);
                                    $n_result_vol=mysqli_num_rows($result_result_vol);
                                    /*if there is no search value in highlow_vol table then search in bliss_vol database*/      
                                        if($n_result_vol > 0 )
                                        {
                                            while($row_avg=mysqli_fetch_row($result_result_vol))                                     //inserting all fetch value to array
                                            {
                                                if($row_avg != null)
                                                { 
                                                          $array2[] = Round($row_avg[0] ,1);
                                                      
                                                            $array_avg[] = Round($row_avg[0] ,1);
                                                }
                                            }
                                        } else {
                                                    $array2[] = 0;
                                                }
                                        /*retrieve low data only when search is empty*/
                                     /*   $sql_movement = "SELECT high, low from `$c_name2` where date = '$row[1]'";
                                         $result_movement=mysqli_query($con_historical,$sql_movement);
                                            $n_movement=mysqli_num_rows($result_movement);
                                                if($n_movement>0)
                                                  {
                                                    while($row=mysqli_fetch_row($result_movement))                                     //inserting all fetch value to array
                                                    {  // echo "hello";
                                                        if($row != null)
                                                        {//echo serialize($row);
                                                              $array2[] = Round($row[0] - $row[1] ,1);      
                                                               
                                                        }
                                                    }
                                                  }
                                                else {
                                                    $array2[] = 0;
                                                }*/
                                    }
                                            
                                
                            }
                        }
                    }
             $array_avg =       array_unique($array_avg);
              
               foreach ($array_avg as $value) {
                   $array_avg_unique[] = $value;
               }
                $size_array =    sizeof($array_avg_unique);
                $quarter_avg =  Round(($array_avg_unique[$size_array - 1] + $array_avg_unique[$size_array - 2])/2,1);
                    echo json_encode(array("a" => $array2,"b" => $n,"c" => $quarter_avg));  
                } 
function closestnumber($number, $candidates) {
    $last = null;
    foreach ($candidates as $cand) {
        if ($cand < $number) {
            $last = $cand;
        } else if ($cand == $number) {
            return $number;
        } else if ($cand > $number) {
            return $last;
        }
    }
    return $last;
}
        ?>
