


<?php
$n=0;
//error_reporting(0);                                 //mysqli_num_rows is showing error so this will not display any error
//ini_set('display_errors', 0);
//$dat1 =  $_POST['date1'];
require './db_connect.php';
 /*$array_all_m[0][0] = ''; //script name
$array_all_m[0][1] = '';     //last vol  
$array_all_m[0][2] = '';  //high
$array_all_m[0][3] = ''; //low
$array_all_m[0][4] = ''; //current
$array_all_m[0][5] = '';*/
$array_all_m  = array();
$dat1 =  $_POST['ar_data'];
$date =  $dat1['date1'];
$search = $dat1['search'];
//$search = "";
//$date='2017-11-23';
$total_data = 0;
$today_date = date("Y-m-d");
           /*get table name from companies from bliss database*/

$con_vol=mysqli_connect("localhost","root","","bliss");
$result_nifty = mysqli_query($con_vol,"SELECT date,time FROM `vol_nifty` order by entry_number DESC limit 1");
                    $n_row_nifty =mysqli_num_rows($result_nifty);
                    if($n_row_nifty >0)
                    {
                        while($row=mysqli_fetch_row($result_nifty))
                        {
                            if($row != null)
                            {  
                               $last_date =  $row[0]." ".date("g:i a", strtotime("$row[1]"));                //take last date of updation assuming that vol_acc table is updating properly
                               $last_date1 =  $row[0];
                          // $last_time_12h = ;
                               /*  $datetime = $row[0]." ".$row[1];       //taking last date and time to variable
                               $last_time=$row[1];*/
                               //echo $datetime;
                            }
                        }
                    }
if($search == "")
{
    $sql = "SELECT * FROM `companies` WHERE 1";   
}
else {
    $sql = "SELECT * FROM `companies` WHERE c_name like '$search%'";   
}

            $result=mysqli_query($con,$sql);
            $n=mysqli_num_rows($result);
                if($n>0)
                  {
                    while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
                    {
                        if($row != null)
                        {
                            
                            $name = $row[0];
                           $d_name = $row[1];
                           $sector = $row[3];
                            $table_name = strtolower("vol_".$name);
                   $table_name = rtrim($table_name);
                    $table_name = ltrim($table_name);
                   //echo $today_date;
                    $result_check = check_result($name,$last_date1);
                                    if($result_check == 0 && $result_check == null)
                                        $array_all_m[$total_data][0] = $name; //script name
                                    else
                                        $array_all_m[$total_data][0] =  $name."  <span  class='small_font pull-right' style='color:rgb(132,194,37);'>(R) </span>";; //script name
                                        
                                      
                        if (strpos($sector, "NIFTY") !== FALSE) { 
                                        
                                        //$array_all_m[$total_data][0] =  $name."  <span  class='small_font pull-right' style='color:rgb(132,194,37);'>(R) </span>";; //script name
                                        $sector = str_replace('(NIFTY 50)', '',$sector);
                                        $array_all_m[$total_data][1] =  "<span style='color:rgb(132,194,37);'>".$sector."</span>";
                                       
                                   }
                                   else{
                                   
                                         $array_all_m[$total_data][1] =  $sector;
                                   }

            /*  if($date != $today_date)    
              {//echo $table_name;*/
                  $result6 =   mysqli_query($con_vol,"SELECT  ATM_vol,ROUND( MAX(ATM_vol) ,1 ),ROUND( MIN(ATM_vol),1 ) FROM `$table_name` where date = '$date' and time > '9:15:00' and time < '10:30:00' and days_of_expire > -1 order by date desc limit 1");          
             /* }  
              else{
                   $result6 = mysqli_query($con,"SELECT current,high,low FROM `highlow_vol` where name = '$name' and date = '$date' and time > '9:30:00' and time < '10:30:00' order by date desc limit 1");
             }*/
           //   echo $result6;
              if($result6)
              {
                    $n6=mysqli_num_rows($result6);
                    // echo $date;
                    if($n6>0)
                    {                     
                       
                        while($row=mysqli_fetch_row($result6))
                        {   
                                $cmp = "";
                              if($row[2])
                              {
                                   $array_all_m[$total_data][2] = Round($row[0],1);  //high
                                //echo $array_all_m[$total_data][1];
                               // $high_low_diff = Round(($row[1]-$row[2]),1); //low
                              }
                            
                        }
                    }
                  
              }    
               if(!isset($array_all_m[$total_data][2]))
                                   {
                                        $array_all_m[$total_data][2] = "";
                                        }
             /* if($date != $today_date)    
              {//echo $table_name;*/
                  $result7 =   mysqli_query($con_vol,"SELECT  ATM_vol,ROUND( MAX(ATM_vol) ,1 ),ROUND( MIN(ATM_vol),1 ) FROM `$table_name` where date = '$date' and time > '12:00:00' and time < '13:30:00' and days_of_expire > -1 order by date desc limit 1");          
             /* }  
              else{
                    $result7 = mysqli_query($con,"SELECT current FROM `highlow_vol` where name = '$name' and date = '$date' and time > '12:00:00' and time < '12:30:00' order by date desc limit 1");
              }  */
                   
                    if($result7)
              { $n7=mysqli_num_rows($result7);
                    if($n7>0)
                    {                     
                        
                        while($row=mysqli_fetch_row($result7))
                        {  
                             //   $array_all_m[$total_data][0] = $name; //script name
                              //  $array_all_m[$total_data][1] = $row[4];     //last vol  
                               //   $array_all_m[$total_data][1] = $row[1]; //current
                               // $array_all_m[$total_data][2] = $row[2];  //high
                            if(isset($array_all_m[$total_data][0]))
                        {
                                $array_all_m[$total_data][3] = Round($row[0],1); //low
                               
                        }
                              //  $array_all_m[$total_data][5] = "<img src='image/".$d_name.".jpg' alt='no img' name='$name' height='15' width='20'/>";
 
                             //   $total_data = $total_data + 1;
                        }
                    }
                    ELSE{
                         $array_all_m[$total_data][3] = ''; //low
                    }
              }
                   
                /*   if($date != $today_date)    
              {//echo $table_name;*/
                  $result8 =   mysqli_query($con_vol,"SELECT  ATM_vol,ROUND( MAX(ATM_vol) ,1 ),ROUND( MIN(ATM_vol),1 ) FROM `$table_name` where date = '$date' and time > '14:50:00' and time < '15:20:00' and days_of_expire > -1 order by date desc limit 1");          
           
              if($result8)
              {
                     $n8=mysqli_num_rows($result8);
                     
                    if($n8>0)
                    {                     
                        
                        while($row=mysqli_fetch_row($result8))
                        {
                           if(isset($array_all_m[$total_data][0]))
                        {
                                $array_all_m[$total_data][4] = Round($row[0],1); //low
                        }
                              //  $array_all_m[$total_data][5] = "<img src='image/".$d_name.".jpg' alt='no img' name='$name' height='15' width='20'/>";
 
                                
                        }
                    }
                    ELSE{
                         $array_all_m[$total_data][4] = ''; //low
                    }
              }
               $result9 =   mysqli_query($con_vol,"SELECT  ATM_vol,ROUND( MAX(ATM_vol) ,1 ),ROUND( MIN(ATM_vol),1 ) FROM `$table_name` where date = '$date' and time > '15:25:00' and time < '16:00:00' and days_of_expire > -1 order by date desc limit 1");          
           
              if($result9)
              {
                     $n9=mysqli_num_rows($result9);
                     
                    if($n9>0)
                    {                     
                        
                        while($row=mysqli_fetch_row($result9))
                        {
                           if(isset($array_all_m[$total_data][0]))
                        {
                                $array_all_m[$total_data][5] = Round($row[0],1); //low
                        }
                              //  $array_all_m[$total_data][5] = "<img src='image/".$d_name.".jpg' alt='no img' name='$name' height='15' width='20'/>";
 
                                
                        }
                    }
                    ELSE{
                         $array_all_m[$total_data][5] = ''; //low
                    }
              }
                 // echo $name." ";
                      if(isset($array_all_m[$total_data][0]))
                        {
                          
                      
                        $max= 0;
                          $min = 0;
                          $vol_trend = "";
                           $diff_vol= Round($max - $min,1);
                           If(($diff_vol < 20) && $min != 0)      
                           {
                         $array_all_m[$total_data][6] = $diff_vol." ".$vol_trend ;
                       
                       
                           }
                           Else{
                                 $array_all_m[$total_data][6] = 0 ;
                                 //$array_all_m[$total_data][7]  = "";
                           }
                        
                             //$total_data = $total_data + 1; 
                      }
                    else{//echo $n." ".$name." <br>";
                          
                          if (strpos($sector, "NIFTY") !== FALSE) { 
                                        
                                        $array_all_m[$total_data][0] =  $name."  <span  class='small_font pull-right' style='color:rgb(132,194,37);'>(R) </span)";; //script name
                                        $sector = str_replace('(NIFTY 50)', '',$sector);
                                        $array_all_m[$total_data][1] =  "<span style='color:rgb(132,194,37);'>".$sector."</span)";
                          }
                          else{
                          $array_all_m[$total_data][0] = $name;
                          $sector = str_replace('(NIFTY 50)', '',$sector);
                                        $array_all_m[$total_data][1] = $sector;
                          }
                                  
                                  //      $total_data = $total_data + 1; 
                      }
                      
                                         if(!isset($array_all_m[$total_data][3]))
                                            {
                                                 $array_all_m[$total_data][3] = "";
                                            }
                                         if(!isset($array_all_m[$total_data][4]))
                                             {
                                                $array_all_m[$total_data][4] = "";
                                             }
                                    if(!isset($array_all_m[$total_data][5]))
                                         {
                                        $array_all_m[$total_data][5] = "";
                                         }
                                          if(!isset($array_all_m[$total_data][6]))
                                         {
                                        $array_all_m[$total_data][6] = "";
                                        }
                    $total_data = $total_data + 1;      
                    }
                   }
  
                 }
              
     
       echo json_encode(array("a" => $array_all_m,"b" => $last_date));  //json code to encrypt
   
    
     
   
function get_cmp($eq_name) {

    
    $csvFile = "http://finance.yahoo.com/d/quotes.csv?s=$eq_name&f=l1";

$csv = readCSV($csvFile);

   return  floatval($csv[0][0]);
}
function readCSV($csvFile){
    $file_handle = fopen($csvFile, 'r');
    while (!feof($file_handle) ) {
        $line_of_text[] = fgetcsv($file_handle);
       

    }
    fclose($file_handle);
    return $line_of_text;
}
function check_result($scrip,$last_date1){
     $con_bliss=mysqli_connect("localhost","root","","bliss");
    //$date = date_create($last_date1);
                //echo $row[13];
                    //$expiry_day = date_format(date_add($date, date_interval_create_from_date_string($row[13].' days')), 'Y-m-d');;
               //echo serialize($expiry_day)." ".$last_date1;
     $expiry_day = date('Y-m-d', strtotime('last thu of this month') );;
   //  date('d.m.Y H:i:s', $date);
                  $sql_earning = "SELECT * FROM `earning2` WHERE name = '$scrip' and date >= '$last_date1' and date < '$expiry_day' ";                                     //FETCHING ALL company namre from db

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

