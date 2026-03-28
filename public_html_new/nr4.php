<?php
set_time_limit (500);
include("db_connect_vol.php");
   $con_bliss=mysqli_connect("127.0.0.1","root","","bliss");
            $sql = "SELECT * FROM `companies` order by c_name ASC";                                     //FETCHING ALL company namre from db
        
        $result=mysqli_query($con,$sql);
        $n=mysqli_num_rows($result);
    
    if($n>0)
      {
        while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
        {
            if($row != null)
            {
                $array2[] = $row[1];
                $array3[] = $row[2];
                $lot_size[] = $row[3];
            }
        }
 
      }
      
       $sql = "SELECT date FROM `vol_nifty` group by date ORDER BY entry_number desc limit 1,3";                                     //FETCHING ALL company namre from db
        
        $result=mysqli_query($con,$sql);
       
    
    if($n>0)
      {$m = 0;
        while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
        {
            if($row != null)
            {   if($m > 0)
                {
                $last_date[$m-1] = $row[0];
                }
               $m++;
            }
        }
      }

 $date2 = date('Y-m-d');
                $date1 = date('Y-m-d', strtotime('-12 day', strtotime($date2)));                                        //   echo $formatted;
    $k=0;                                                        //$formatted = "";
    for ($j = 0 ; $j < $n; $j++)                                               //calculate last inserted value is maximum of particular or not
        {  // $sel_db =  mysql_select_db("",$con);
            //$table_name = strtolower("vol_".$array2[$i]);    
        
 $c_name = $array2[$j] ;     
 
 
         // echo "<br>".$c_name." ";                                        
  if (!preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $c_name))
{
     //echo "pregmatch";
      $c_name = preg_replace('/[^A-Za-z0-9\-]/', '', $c_name); // Removes special chars.
  //echo $search."999";

             if($c_name == 'nifty' || $c_name == 'NIFTY')
            {
               // $search='^NSEI';
         $c_name = "CNX_NIFTY";
                // $c_name = $search;//".NS";
            }
            else  if($c_name == 'banknifty' || $c_name == 'BANKNIFTY')
            {
               // $search='^NSEI';
        $c_name = "NIFTY_BANK";
                // $c_name = $search;//".NS";
            }
     

$csvFile = "https://www.quandl.com/api/v3/datasets/NSE/$c_name.csv?&start_date=$date1&end_date=$date2&api_key=Y7iNs1yEoNkuGaVLyEz4";

$csv = readCSV($csvFile);
/*echo '<pre>';
print_r($csv);
echo '</pre>';*/
$array_all2 ;
$total_data = 0;
$total_data_7 = 0;
$total_data_6 = 0;
     for($i = 1 ;$i < sizeof($csv); $i++)     
     {   if($csv[$i])
        {
           $date = new DateTime($csv[$i][0]);
            $date_hl = $date->format('d M Y');
            if($total_data < 4)
            {
                 $array_all[$total_data][0] = $date_hl;
                $array_all[$total_data][1] = round( $csv[$i][2] , 1)."  -  ".round( $csv[$i][3] , 1);
                $array_all[$total_data][2] = round( ($csv[$i][2] - $csv[$i][3]) , 1);
                $array_all[$total_data][3] = round( ($csv[$i][4]) , 1);
                $total_data = $total_data + 1;
            }
            if($total_data < 7)
            {
                 $array_all_7[$total_data_7][0] = $date_hl;
                $array_all_7[$total_data_7][1] = round( $csv[$i][2] , 1)."  -  ".round( $csv[$i][3] , 1);
                $array_all_7[$total_data_7][2] = round( ($csv[$i][2] - $csv[$i][3]) , 1);
                $array_all_7[$total_data_7][3] = round( ($csv[$i][4]) , 1);
                $total_data_7 = $total_data_7 + 1;
            }
            if($total_data < 6)
            {
                 $array_all_6[$total_data_7][0] = $date_hl;
                $array_all_6[$total_data_7][1] = round( $csv[$i][2] , 1)."  -  ".round( $csv[$i][3] , 1);
                $array_all_6[$total_data_7][2] = round( ($csv[$i][2] - $csv[$i][3]) , 1);
                $array_all_6[$total_data_7][3] = round( ($csv[$i][4]) , 1);
                $total_data_6 = $total_data_6 + 1;
            }
        }
     }   
     //echo serialize($array_all);
  $min =   min(array_column($array_all, 2));
  $min_7 = min(array_column($array_all_7, 2));
  $min_6 = min(array_column($array_all_6, 2));
  /*  for($i = 0;$i < 4;$i++)
    {
        
    }*/
 $min_value_index =   array_keys(array_column($array_all, 2), $min);
 $min_value_index_7 =   array_keys(array_column($array_all_7, 2), $min_7);
 $min_value_index_6 =   array_keys(array_column($array_all_6, 2), $min_6);
 //echo $min_value_index[0];
 
 $table_name = "vol_".$array2[$j];
// echo serialize($last_date)." ".$table_name;
 /*$sql_minimum_vol = "SELECT time,ATM_vol FROM `$table_name` where date = '$last_date[0]' and ATM_vol = (SELECT MIN(ATM_vol) FROM `$table_name` where date = '$last_date[0]')";
  $result_minimum_vol=mysqli_query($con,$sql_minimum_vol);
        if($result_minimum_vol)
        {
        
                while($row=mysqli_fetch_row($result_minimum_vol))                                     //inserting all fetch value to array
                {
                    if($row != null)
                    {
                        $min_time = $row[0];
                        $min_vol = $row[1];
                    }
                }
        }
  $sql_maximum_vol = "SELECT time,ATM_vol FROM `$table_name` where date = '$last_date[0]' and ATM_vol = (SELECT MAX(ATM_vol) FROM `$table_name` where date = '$last_date[0]')";
  $result_maximum_vol=mysqli_query($con,$sql_maximum_vol);
        if($result_maximum_vol)
        {
            while($row=mysqli_fetch_row($result_maximum_vol))                                     //inserting all fetch value to array
              {
                  if($row != null)
                  {
                      $max_time = $row[0];
                      $max_vol = $row[1];
                  }
              }
        }      
 $sql_minimum_vol = "SELECT time,ATM_vol FROM `$table_name` where date = '$last_date[1]' and ATM_vol = (SELECT MIN(ATM_vol) FROM `$table_name` where date = '$last_date[1]')";
  $result_minimum_vol=mysqli_query($con,$sql_minimum_vol);
        if($result_minimum_vol)
        {
                while($row=mysqli_fetch_row($result_minimum_vol))                                     //inserting all fetch value to array
                {
                    if($row != null)
                    {
                        $min_time2 = $row[0];
                        $min_vol2 = $row[1];
                    }
                }
        }
  $sql_maximum_vol = "SELECT time,ATM_vol FROM `$table_name` where date = '$last_date[1]' and ATM_vol = (SELECT MAX(ATM_vol) FROM `$table_name` where date = '$last_date[1]')";
  $result_maximum_vol=mysqli_query($con,$sql_maximum_vol);
        if($result_maximum_vol)
        {
            while($row=mysqli_fetch_row($result_maximum_vol))                                     //inserting all fetch value to array
              {
                  if($row != null)
                  {
                      $max_time2 = $row[0];
                      $max_vol2 = $row[1];
                  }
              }
        }  */
 
 $sql_earning = "SELECT * FROM `earning2` WHERE name = '$array2[$j]' and date > current_date";                                     //FETCHING ALL company namre from db
        
        $result_earning=mysqli_query($con_bliss,$sql_earning);
        if($result_earning)
        {
            $row_of_result =  mysqli_num_rows($result_earning);
        }
  
// echo $max_vol." ".$max_time." ".$min_time." ".$min_vol." ".$c_name;
 
        if($min_value_index[0] == 0 && $min_value_index_7[0] != 0 && $min_value_index_6[0] != 0 && $row_of_result == 0 )//&& $max_time < $min_time && $max_time2 < $min_time2'
        {
          //  echo $c_name." ".serialize($array_all[0])."<br>" ;
            $array_all2[$k][0] =  $c_name;
            $array_all2[$k][1] =  $array_all[0][0];
            $array_all2[$k][2] =   $array_all[0][1];
            $array_all2[$k][3] =   $array_all[0][2];
            $array_all2[$k][4] = round( (100 * $array_all[0][2]) / $array_all[0][3] , 1);
           /* $array_all2[$k][5] =   $min_vol;
            $array_all2[$k][6] =   $max_vol;*/
            $k = $k + 1;
        }
    }
}
   $array_all2 =    subval_sort($array_all2,4);
      echo  serialize($array_all2);
 function readCSV($csvFile){
    $file_handle = fopen($csvFile, 'r');
    while (!feof($file_handle) ) {
        $line_of_text[] = fgetcsv($file_handle);
    }
    fclose($file_handle);
    return $line_of_text;
} 
function subval_sort($a,$subkey) {
	foreach($a as $k=>$v) {
		$b[$k] = strtolower($v[$subkey]);
	}
	asort($b);
	foreach($b as $key=>$val) {
		$c[] = $a[$key];
	}
	return $c;
                         }
     ?>