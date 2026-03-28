<?php
date_default_timezone_set("Asia/Kolkata");
 $today =  date("Y-m-d H:i:s");
// $today =  date("2016-10-28 16:32:4");
 // $current_hour = 10;
 $current_hour = date('H');
    $today_timestamp = strtotime($today);
   // echo $today_timestamp."<br>";
$day_of_week = date( "w", $today_timestamp);
   // echo $day_of_week;
if($day_of_week > 0 && $day_of_week < 6 && $current_hour > 11 && $current_hour < 15)
{
   $vol_test_report = "";
    $datetime = "";
    $txt_vol_all_scrip = "";
     $txt_vol_scrip = "";
 $con_all=mysqli_connect("localhost","root","","bliss_vol_all"); 
 //$con=mysqli_connect("localhost","root","","bliss_vol"); 
    if (mysqli_connect_errno())
    {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
    }
   
 //   $to_time = strtotime("13:00:00");
    
    $sql6 = "SELECT date,time FROM `vol_nifty` order by entry_number DESC limit 1" ;                  //select db

  $result6 = mysqli_query($con_all,$sql6);  
            $n6=mysqli_num_rows($result6);            
            if($n6>0)
            {
              while($row=mysqli_fetch_row($result6))
              {
                  if($row != null)
                  {  $nifty_last_date =  $row[0];                //take last date of updation assuming that vol_acc table is updating properly
                    // $datetime = $row[0]." ".$row[1];       //taking last date and time to variable
                     $nifty_last_time = $row[1];  
                      $datetime = $row[0]." ".$row[1];
                     
                      $to_time = strtotime($datetime);
                 echo $datetime;
                  }
               }
               
            }
   $vol_time = $datetime;
        $from_time = $today_timestamp;
              $test_result = round(abs($to_time - $from_time) / 60,2);
  echo $today_timestamp ."  ".$test_result;

        if($test_result < 60)
        {
            $vol_test_report = "All script vol is perfectly working";
            $vol_report = 0;   
            
            $sql = "SELECT * FROM `companies` order by c_name ASC";                                     //FETCHING ALL company namre from db
        
                        $result=mysqli_query($con_all,$sql);
                        $n=mysqli_num_rows($result);

                    if($n>0)
                      {
                        while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
                        {
                            if($row != null)
                            {
                                $array2[] = $row[1];
                               // $array3[] = $row[2];
                            }
                        }
                         

$before_time =  newtime($nifty_last_time);
                        for ($i = 0 ; $i < $n; $i++)                                               //calculate last inserted value is maximum of particular or not
                        {  // $sel_db =  mysql_select_db("",$con);
                            $table_name = strtolower("vol_".$array2[$i]);
                           $table_name = rtrim($table_name);
                            if($array2[$i] == 'SINTEX')
                            {
                                echo $array2[$i]."fdsf";
                            }
                                
                             $result1 = mysqli_query($con_all,"SELECT * FROM `$table_name` WHERE date = '$nifty_last_date' and time between '$before_time' and '$nifty_last_time' ORDER BY date and time desc limit 1");
                                $n6=mysqli_num_rows($result1);            
                                 if (mysqli_errno($con_all))   
                                 {
                                     echo "error ".$table_name."---";
                                     $txt_vol_all_scrip = $txt_vol_all_scrip." <tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;' >"
                                        . "<td>Test Parameter error</td>"
                                        . "<td>".$table_name."</td>"
                                        . "<td> </td>"
                                         . "<td></td>"
                                         . "</tr>";
                                 }                              
 
                                    if($n6 < 1)
                                    {
                                       
                                        $txt_vol_all_scrip = $txt_vol_all_scrip." <tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;' >"
                                        . "<td>Test All strike</td>"
                                        . "<td>".$table_name."</td>"
                                        . "<td></td>"
                                         . "<td>1</td>"
                                         . "</tr>";                                   
                                   echo "yess";
                                    }
                                  /*  else
                                    {
                                        $result1 = mysqli_query($con,"SELECT * FROM `$table_name` WHERE date = '$nifty_last_date' and time = '$nifty_last_time' ORDER BY date and time desc limit 1");
                                        $n6=mysqli_num_rows($result1);
                                            
                                                if($n6 < 1)
                                                {   
                                                     $txt_vol_scrip = $txt_vol_scrip." <tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;' >"
                                                        . "<td>Test ATM strike</td>"
                                                        . "<td>".$table_name."</td>"
                                                        . "<td></td>"
                                                        . "<td>1</td>"
                                                        . "</tr>";
                                                }
                                            
                                    }*/
                                  
                                
                            }
                      }
            
        }
         else 
         {
             $vol_test_report = "Problem in All script vol";
             $vol_report = 1;
         }

 $con=mysqli_connect("localhost","root","","bliss"); 
 
    if (mysqli_connect_errno())
    {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
    }
   
 //   $to_time = strtotime("13:00:00");
    
    $sql6 = "SELECT date,time FROM `equity_data` order by entry_number DESC limit 1" ;                  //select db

  $result6 = mysqli_query($con,$sql6);  
            $n6=mysqli_num_rows($result6);            
            if($n6>0)
            {
              while($row=mysqli_fetch_row($result6))
              {
                  if($row != null)
                  {  /*$last_date1 =  $row[0];                //take last date of updation assuming that vol_acc table is updating properly
                     $datetime = $row[0]." ".$row[1];       //taking last date and time to variable
                     $last_time=$row[1];  */
                      $datetime = $row[0]." ".$row[1];
                      $to_time = strtotime($datetime);
              //   echo $datetime;
                  }
               }
               
            }
    $equity_time = $datetime;
        $from_time = $today_timestamp;
        $test_result = round(abs($to_time - $from_time) / 60,2);

        if($test_result < 60)
        {
            $equity_test_report = "All equity data is perfectly working";
            $equity_report = 0;
        }
         else 
         {
             $equity_test_report = "Problem in All equity data";
             $equity_report = 1;
         }
          $txt = "<table border='1' style=' background-color: #474545;  color: #ffffff;' width:40%><tr>"
                                    . "<th>Report id</th>"
                                    . "<th>Report</th>"  
                                       . "<th>Time</th>"                               
                                     . "<th>Report flag</th>"   
                  ."</tr>"
                  . "<tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;' >"
                                   . "<td>Test1</td>"
                                   . "<td>".$vol_test_report."</td>"
                                   . "<td>".$vol_time."</td>"
                                    . "<td>".$vol_report."</td>"
                  . "</tr>".$txt_vol_all_scrip." ".$txt_vol_scrip
                  
          . "<tr style='background-color:rgb(132,194,37);  color: #000000; font-weight: bold;' >"
                                   . "<td>Test2</td>"
                                   . "<td>".$equity_test_report."</td>"
                                    . "<td>".$equity_time."</td>"
                                    . "<td>".$equity_report."</td>"
                  . "</tr>";
                            $txt .="</table>";
          $to ="vineetjain495@gmail.com, swati.patel@blissquants.com";
                            $subject="Daily Data Report   ".  date('Y-M-d');
                            $headers  = 'MIME-Version: 1.0' . "\r\n";
                            $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
                         //   $headers .="cc:Rupak Shah <rupak.shah99@gmail.com>";
                        mail($to, $subject, $txt, $headers);
                         // header("Location:Bliss_Daily_Data_Display.php");
 
}
 function newtime($time,$minute=30){
    $time=strtotime($time);
    $m=date("i",$time)*1;
    $h=date("H",$time)*1;
    if($m<$minute){
        $h=$h-1;
    }
    return date("H:i:s",strtotime($h.":".$minute.":00"));
}
?>
