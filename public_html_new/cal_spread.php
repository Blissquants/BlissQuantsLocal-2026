<?php
$search_val =  $_POST['search'];
//$search_val = 'as';
 $con=mysqli_connect("localhost","root",""); 
                            if (mysqli_connect_errno())
                                {
                                echo "Failed to connect to MySQL: " . mysqli_connect_error();
                                }
                             else 
                                {
                                    $sel_db =  mysqli_select_db($con,"bliss");
                                }
                                $total_data = 0;
     if($search_val == "")
     {
             $sql3 = "SELECT * FROM `cal_spread` WHERE  date = (SELECT date
FROM `cal_spread` ORDER BY id DESC  LIMIT 0, 1) and Time = (SELECT Time
FROM `cal_spread` ORDER BY id DESC  LIMIT 0, 1) order by spread desc";  
     }
     else{
         $sql3 = "SELECT * FROM `cal_spread` WHERE  date = (SELECT date
FROM `cal_spread` ORDER BY id DESC  LIMIT 0, 1) and Time = (SELECT Time
FROM `cal_spread` ORDER BY id DESC  LIMIT 0, 1)  and script like '$search_val%' order by spread desc";  
     }
            $result3 = mysqli_query($con,$sql3);
            $n3=mysqli_num_rows($result3);
                        
                         if($n3>0)
                            {
                              while($row=mysqli_fetch_row($result3))
                              {
                                  if($row != null && $row[4] > 2)
                                  { 
                                      $datetime =  $row[2]." ".$row[3];
                          $array_all[$total_data][0] = $row[1];
                         $array_all[$total_data][1] = $row[4];
                       $array_all[$total_data][2] = $row[8];
                       $array_all[$total_data][3] = $row[5];
                       $array_all[$total_data][4] = $row[6];
                       $total_data++;
                                  }
                              }
                            }
                
      if($total_data == 0)
       {
            echo "No Data";
       }
       else
       {
       echo json_encode(array("a" => $array_all,"b" => $total_data,"last_updation_time"=> $datetime  ));  //json code to encrypt
       }
                            
                            ?>
