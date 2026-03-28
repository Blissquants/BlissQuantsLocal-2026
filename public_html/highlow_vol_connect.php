<?php
$n=0;
error_reporting(0);                                 //mysqli_num_rows is showing error so this will not display any error
ini_set('display_errors', 0);
//$dat1 =  $_POST['date1'];

 $array_all_m[0][0] = 'Data is not available for this time duration. Try to change time duration'; //script name
$array_all_m[0][1] = '';     //last vol  
$array_all_m[0][2] = '';  //high
$array_all_m[0][3] = ''; //low
$array_all_m[0][4] = ''; //current
$array_all_m[0][5] = '';
$array_all_m[0][6] = '';

$dat1 =  $_POST['ar_data'];
$dates1 =  $dat1['date1'];
//$dates1 = "2016-11-25";
//$sort =  $dat1['sort'];
$search = $dat1['search'];
//$search = "hcc";
//$dates1 = "week";
/*allocate table column name according to time filter*/
if($dates1 == "1day")
{
    $high = "high";
    $low = "low";
    $sort1 = "day_max_change";
    $sort2 =  "day_min_change";
    $date = date("Y-m-d");
$startdate= date('Y-m-d',(strtotime ( '-1 day' , strtotime ( $date) ) ));
}
elseif($dates1 == "week")
{
     $high = "w_high";
    $low = "w_low";
      $sort1 = "week_max_change";
    $sort2 = "week_min_change";
    $date = date("Y-m-d");
$startdate= date('Y-m-d',(strtotime ( '-7 day' , strtotime ( $date) ) ));
}
elseif($dates1 == "one_m")
{
     $high = "m_high";
    $low = "m_low";
    $sort1 = "month_max_change";
    $sort2 = "month_min_change";
    $date = date("Y-m-d");
$startdate= date('Y-m-d',(strtotime ( '-30 day' , strtotime ( $date) ) ));
}
$sort = "asc";
 $con=mysqli_connect("localhost","root","","bliss_vol");
                     $result6 = mysqli_query($con,"SELECT date,time FROM `vol_nifty` order by entry_number DESC limit 1");
                    $n6=mysqli_num_rows($result6);
                    if($n6>0)
                    {
                        while($row=mysqli_fetch_row($result6))
                        {
                            if($row != null)
                            {  
                               $last_date1 =  $row[0];                //take last date of updation assuming that vol_acc table is updating properly
                               $datetime = $row[0]." ".date("g:i a", strtotime("$row[1]"));       //taking last date and time to variable
                               $last_time=$row[1];
                              // echo $last_date1;
                            }
                        }
                    }
include('db_connect.php');
        /*if search is empty then retrieve all script having last time */
        if($search == "")
        {
        $sql = "SELECT name,d_name,cmp,$high,$low,current,$sort1,date FROM `highlow_vol` where time = (SELECT time FROM `highlow_vol` order by id DESC limit 1) order by $sort1 $sort";                                     //FETCHING ALL company namre from db
        }
        else {/*retrieve only last search data*/
                $sql = "SELECT name,d_name,cmp,$high,$low,current,$sort1,date FROM `highlow_vol` where name like '$search%' and id IN ( SELECT MAX(id) FROM `highlow_vol` GROUP BY name )";                                     //FETCHING ALL company name from db


        }
        $result=mysqli_query($con,$sql);
        $n=mysqli_num_rows($result);
     
        $total_data = 0 ;
      
        /*if there is no search value in highlow_vol table then search in bliss_vol database*/      
         if($n < 1 )
        {    /*get table name from companies from bliss database*/
            $sql = "SELECT * FROM `companies` WHERE c_name LIKE '$search%'";    
            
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
                        }
                    }

                    $table_name = rtrim(ltrim(strtolower("vol_".$name)));

                    /*get vol from bliss_vol database*/
                   
                        
                        $wdate = date('Y-m-d', strtotime('-7 days', strtotime($last_date1)));
                        $mdate = date('Y-m-d', strtotime('-30 days', strtotime($last_date1)));
                        /*filter date according from user*/
                        if($dates1 == "1day")
                        {
                           $date = $last_date1;
                        }
                        elseif($dates1 == "week")
                        {
                            $date = $wdate ;
                        }
                        elseif($dates1 == "one_m")
                        {
                           $date = $mdate;
                        }      
                        
                        $sql3 = "SELECT date, ROUND( ATM_vol, 1 ) as current ,maxv.maxvol,maxv.minvol,equity 
                                   FROM `$table_name`,(SELECT  ROUND( MAX(ATM_vol) ,1 ) as maxvol,ROUND( MIN(ATM_vol),1 ) as minvol FROM `$table_name` where date BETWEEN '$date'
                                   AND '$last_date1'
                                   )maxv
                                   where (select count(date) FROM `$table_name` where date between '$date' and '$last_date1') > 1 
                                   ORDER BY entry_number DESC
                                   LIMIT 1";
                }
                $result_get_atm =mysqli_query($con,$sql3);
                $n=mysqli_num_rows($result_get_atm);
              
                if($n>0)
                {//echo "1";
                    while($row=mysqli_fetch_row($result_get_atm))                                     //inserting all fetch value to array
                    {
                        if($row != null)
                        {/*insert data in array*/
                            //echo serialize($array_all_m) ;
                           // echo "2";
                              $result_check = check_result($row[0],$last_date1);
               if($result_check == 0 && $result_check == null)
                    $array_all_m[$total_data][0] = $row[0]; //script name
               else
                   $array_all_m[$total_data][0] = $row[0]."  <span  class='small_font pull-right' style='color:rgb(132,194,37);'>(R) </span>"; //script name
                                $array_all_m[$total_data][1] = $row[4];     //last vol  
                                $array_all_m[$total_data][2] = $row[2];  //high
                                $array_all_m[$total_data][3] = $row[3]; //low
                                $array_all_m[$total_data][4] = $row[1]; //current
                                $array_all_m[$total_data][5] = "<img src='image/".$d_name.".jpg' alt='no img' name='$name' height='15' width='20'/>";
 
                                $total_data = $total_data + 1;
                                
                        }
                    }
                }
                else{/* if data is not available in blis vol db then get from bliss vol all*/
                    $con_all = mysqli_connect("localhost", "root", "" , "bliss_vol_all");
                            
                      $sql3 = "SELECT date, ROUND( ATM_vol, 1 ) as current ,maxv.maxvol,maxv.minvol,equity 
                                   FROM `$table_name`,(SELECT  ROUND( MAX(ATM_vol) ,1 ) as maxvol,ROUND( MIN(ATM_vol),1 ) as minvol FROM `$table_name` where date BETWEEN '$date'
                                   AND '$last_date1'
                                   )maxv
                                   where (select count(date) FROM `$table_name` where date between '$date' and '$last_date1') > 2 
                                   ORDER BY entry_number DESC
                                   LIMIT 1";
               
                $result_get_atm =mysqli_query($con_all,$sql3);
                $n=mysqli_num_rows($result_get_atm);
                    
                    
                    
                    
                }
        }
    else/* insert into array when data present in highlow_vol */
      {//  echo "helo";
        while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
        {
            if($row != null)
            {/*insert high data in array*/
               $result_check = check_result($row[0],$row[7]);
               if($result_check == 0 && $result_check == null)
                    $array_all_m[$total_data][0] = $row[0]; //script name
               else
                   $array_all_m[$total_data][0] = $row[0]."  <span  class='small_font pull-right' style='color:rgb(132,194,37);'>(R) </span>"; //script name
                    $array_all_m[$total_data][1] = $row[2];     //last vol  
                    $array_all_m[$total_data][2] = $row[3];  //high
                    $array_all_m[$total_data][3] = $row[4]; //low
                    $array_all_m[$total_data][4] = $row[5]; //current
                    $array_all_m[$total_data][5] = "<img src='image/".$row[1].".jpg' alt='no img' name='$row[0]' height='15' width='20'/>";
                    $array_all_m[$total_data][6] =  $row[6];  //diff of current and high
                    
                     $sql_previous = "select date,time,spot,ROUND( ATM_vol, 1) from `$table_name` Group by date DESC LIMIT 1,1";                                     //FETCHING ALL company namre from db
     
                        $result_previous=mysqli_query($con_vol,$sql_previous);
                        $n_previous=mysqli_num_rows($result_previous);

                      
                         if($n_previous > 0 )
                         {
                            while($row=mysqli_fetch_row($result_previous))                                     //inserting all fetch value to array
                            {
                                if($row != null)
                                {

                                        $array_all_m[$total_data][7] = $row[2]; //script name

                                        $array_all_m[$total_data][8] = $row[3];     //last vol  



                                }
                            }
                        }

                       $sql_first_vol = "select date,time,spot,ROUND( ATM_vol, 1) from `$table_name` Group by date order by entry_number desc limit 1";                                     //FETCHING ALL company namre from db

                        $result_first_vol=mysqli_query($con_vol,$sql_first_vol);
                        $n_first_vol=mysqli_num_rows($result_first_vol);

                      
                         if($n_first_vol > 0 )
                         {
                                while($row=mysqli_fetch_row($result_first_vol))                                     //inserting all fetch value to array
                                {
                                    if($row != null)
                                    {

                                            $array_all_m[$total_data][9] = $row[3]; //script name

                                    }
                                }
                              }
                    
                    $total_data = $total_data + 1;
            }
        }
      }/*retrieve low data only when search is empty*/
       if($search == "")
        {
        $sql = "SELECT name,d_name,cmp,$high,$low,current,$sort2,date FROM `highlow_vol` where time = (SELECT time FROM `highlow_vol` order by id DESC limit 1) order by $sort2 $sort";                                     //FETCHING ALL company namre from db
        }
        else 
        {$sql = "SELECT name,d_name,cmp,$high,$low,current,$sort1,date FROM `highlow_vol` where name like '$search%' and id IN ( SELECT MAX(id) FROM `highlow_vol` GROUP BY name )"; 
        }
        $result=mysqli_query($con,$sql);
      $n=mysqli_num_rows($result);
      $total_data = 0 ;
       /*low vol data*/
    if($n>0)
      {
        while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
        {
            if($row != null)
            {/*insert low data in array*/
                    $result_check = check_result($row[0],$row[7]);
               if($result_check == 0 && $result_check == null)
                    $array_all_n[$total_data][0] = $row[0]; //script name
               else
                   $array_all_n[$total_data][0] = $row[0]."  <span  class='small_font pull-right' style='color:rgb(132,194,37);'> (R) </span>";; //script name
                    $array_all_n[$total_data][1] = $row[2]; //last vol  
                    $array_all_n[$total_data][2] = $row[3];  //high
                    $array_all_n[$total_data][3] = $row[4];     //low
                    $array_all_n[$total_data][4] = $row[5]; //current
                    $array_all_n[$total_data][5] = "<img src='image/".$row[1].".jpg' alt='no img' name='$row[0]' height='15' width='20'/>";
                    $array_all_n[$total_data][6] =  $row[6];;  //diff of current and low
                 // get_spot_high_low($scrip,$startdate,$date);
                    $total_data = $total_data + 1;
            }
        }
      }
        echo json_encode(array("a" => $array_all_m,"b" => 40,"c" => $array_all_n,"d" => $datetime));  //json code to encrypt
   
    
   /* function subval_sort($a,$subkey) {
	foreach($a as $k=>$v) {
		$b[$k] = strtolower($v[$subkey]);
	}
	asort($b);
	foreach($b as $key=>$val) {
		$c[] = $a[$key];
	}
	return $c;
}*/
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


function get_spot_high_low($scrip,$startdate,$date)
{
        $csvFile = "https://www.quandl.com/api/v3/datasets/NSE/$scrip.csv?&start_date='$startdate'&end_date='$date'&api_key=Y7iNs1yEoNkuGaVLyEz4";
$total_data = 0;
$csv = readCSV($csvFile);

for($i = 1 ;$i < sizeof($csv); $i++)     
     {   if($csv[$i])
        {
           $date = new DateTime($csv[$i][0]);
            $date_hl = $date->format('d M Y');

           $array_all[$total_data][0] = $date_hl;
             $array_all[$total_data][1] = round( $csv[$i][2] , 1);
              $array_all[$total_data][2] = round( $csv[$i][3] , 1);
               $total_data = $total_data + 1;
        }
     }  

$min = min( array_column( $array_all, 2 ) );
$max = max( array_column( $array_all, 1 ) );
     //echo serialize($array_all);
     return $max." - ".$min;
}

function readCSV($csvFile){
    $file_handle = fopen($csvFile, 'r');
    while (!feof($file_handle) ) {
        $line_of_text[] = fgetcsv($file_handle);
    }
    fclose($file_handle);
    return $line_of_text;
}
/*function get_cmp($eq)
{
       $file ="http://www.google.com/finance/info?q=NSE:$eq";
                                                 //  echo $file;

                                       //Obtain Quote Info
                                         $quote = file_get_contents($file);

                                       //Remove CR's from ouput - make it one line
                                         $json = str_replace("\n", "", $quote);

                                        //Remove //, [ and ] to build qualified string  
                                          $data = substr($json, 4, strlen($json) -5);

                                        //decode JSON data
                                          $json_output = json_decode(utf8_decode($data));

                                          $cmp = floatval(str_replace(',', '',$json_output->l));

                                          return $cmp;
}*/
?>

