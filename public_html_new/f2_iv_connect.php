<?php
$array_all_m  = array();;
$total_data = 0;
include("./db_connect.php");
$search =  $_POST['search'];
//$search = "IRB";
  /*  if($search == "")
    $sql = "SELECT * FROM `iv`   where sector like '%nifty%' and date = (select date from `iv` order by id desc limit 1) and time = (select time from `iv` order by id desc limit 1) and  (Quarter_Avg_iv - yesterday_iv) <= 2 and  (Quarter_Avg_iv - yesterday_iv) > 0  order by sector ASC";    
     else {
      $sql = "SELECT * FROM `iv`   where name like '$search%' and sector like '%nifty%' and date = (select date from `iv` order by id desc limit 1) and time = (select time from `iv` order by id desc limit 1) and  (Quarter_Avg_iv - yesterday_iv) <= 2 and  (Quarter_Avg_iv - yesterday_iv) > 0  order by sector ASC";
}
            
            $result_scrip=mysqli_query($con,$sql);
            $n_scrip=mysqli_num_rows($result_scrip);
                if($n_scrip>0)
                  {
                    while($row=mysqli_fetch_row($result_scrip))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row[2] != null)
                        {//echo serialize($row);
                              $movement = explode(" - ", $row[4]);
                            if($movement[0] <= 2 && $movement[1] <= 2 && $movement[2] <= 2 )
                            {
                          $row[14] = date('d M Y', strtotime('-3 days', strtotime($row[14])));;
                             
                          
                                     $row[2] = str_replace('(NIFTY 50)', '',$row[2]);
                                        $array_all_m[$total_data][0] = "<span onclick='showdata2(\"$row[1]\");' name='$row[1]' style='color: rgb(132,194,37); '>$row[1]</span>";
                                        $array_all_m[$total_data][1] = "<span style='color: rgb(132,194,37);'>". $row[2]."</span>";
                                       
                                        $array_all_m[$total_data][2] = "<span style='color: rgb(132,194,37);'>". $row[3]."</span>";
                                        $array_all_m[$total_data][3] = "<span style='color: rgb(132,194,37);'>".$row[4] ."</span>";
                                        $array_all_m[$total_data][4] = "<span onclick='showdata_daily_vol(\"$row[1]\");' name='$row[1]' style='color: rgb(132,194,37); '>".Round($row[5],1)."</span>";
                                        $array_all_m[$total_data][5] = "<span style='color: rgb(132,194,37);'>". $row[17]."</span>";
                                        $array_all_m[$total_data][6] = "<span style='color: rgb(132,194,37);'>". $row[18]."</span>";
                                        $array_all_m[$total_data][7] = "<span style='color: rgb(132,194,37);'>". $row[6] ."</span>";
                                        $array_all_m[$total_data][8] = "<span style='color: rgb(132,194,37);'>". $row[7] ."</span>";
                                        $array_all_m[$total_data][9] = "<span style='color: rgb(132,194,37);'>". $row[9] ."</span>";
                                        $array_all_m[$total_data][10] = "<span style='color: rgb(132,194,37);'>". $row[10] ."</span>";
                                        $array_all_m[$total_data][11] = "<span style='color: rgb(132,194,37);'>".$row[11] ."</span>";
                                        $array_all_m[$total_data][12] = "<span style='color: rgb(132,194,37);'>". $row[8] ."</span>";
                                        $array_all_m[$total_data][13] = "<span style='color: rgb(132,194,37);'>". $row[14]."</span>";
                                        $array_all_m[$total_data][14] = "<span style='color: rgb(132,194,37);'>". $row[12]."</span>";
                                        $array_all_m[$total_data][15] = "<span style='color: rgb(132,194,37);'>". $row[16]."</span>";
                                        $array_all_m[$total_data][16] =   $total_data;
                                                $total_data = $total_data + 1; 
                                         
                            }
                            
                            
                          //   echo "<tr><td>". $row[1]."</td><td>". $row[2]."</td><td>". $row[11]."</td><td>". $row[3]."</td><td>".$row[4]."</td><td>".$row[7]."</td><td>".$row[8]."</td><td>".$row[9]."</td><td>".$row[10]."</td></tr>";
                        }
                         $curr_time = $row[15];
                    }
                  }*/
                 if($search == "")
    $sql = "SELECT * FROM `iv`   where  date = (select date from `iv` order by id desc limit 1) and time = (select time from `iv` order by id desc limit 1)  and  (((yesterday_iv - Quarter_Avg_iv ) > -15  and (yesterday_iv - Quarter_Avg_iv ) <= 5  and  yesterday_iv >= 33)) order by sector ASC";    
            else {
      $sql = "SELECT * FROM `iv`   where name like '$search%'  and date = (select date from `iv` order by id desc limit 1) and time = (select time from `iv` order by id desc limit 1)  and  (((yesterday_iv - Quarter_Avg_iv ) > -15  and (yesterday_iv - Quarter_Avg_iv ) <= 5  and  yesterday_iv >= 33)) order by sector ASC";    
}// q AVG VOL >= 33 AND Crt VOL > Q avg VOL by max 5% AND (Qhigh Vol - crt vol)> (crtvol- Q low vol) AND mov >=2.5
            
            $result_scrip=mysqli_query($con,$sql);
            $n_scrip=mysqli_num_rows($result_scrip);
                if($n_scrip>0)
                  {//if($movement[0] >= 3 && $movement[1] >= 3 && $movement[2] >= 3 )
                    while($row=mysqli_fetch_row($result_scrip))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row[2] != null)
                        {
                         $movement = explode(" - ", $row[4]);
                            $average_mov = array_sum($movement) / count($movement);
                            if($average_mov  >= 2.5)
                            {//echo $row[1];
                                $quarter_maxmin = explode(" - ", $row[7]);
                                if(($row[5] - $quarter_maxmin[0]) < ($quarter_maxmin[2] - $row[5]))
                              {
                                if($movement[0] >= 2.5 && $movement[1] >= 2.5 && $movement[2] >= 2.5 )
                                {
                                $row[14] = date('d M Y',strtotime($row[14]));;
                             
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
                            }
                         }
                     }
                         $curr_time = $row[16];
                        }
                    }
                  } 
                  
                 $curr_time = date("g:i a", strtotime("$curr_time"));
 // $Script=array("ADANIPORTS","AMBUJACEM","ASIANPAINT","BAJFINANCE");
  
  

      echo json_encode(array("a" => $array_all_m, "b" => $curr_time));  //json code to encrypt
 
?>
         