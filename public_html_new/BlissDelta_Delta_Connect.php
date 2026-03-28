<?php
$total_data =0;
$array_all = array(array());
$data=$_POST['ar_data'];
$search=$data['c_name2'];
$date1=$data['date1'];
/*$search="M&MFIN";
$date1="2017-06-16";*/

     if($search == 'nifty' || $search == 'NIFTY')
            {
               // $search='^NSEI';
         $search = "CNX_NIFTY";
                 $c_name = $search;//".NS";
            }
 else {
      //  $c_name = $search.".NS";
        $c_name = $search;
 }       
 if (preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $search))
{
     
      $search = preg_replace('/[^A-Za-z0-9\-]/', '', $search); // Removes special chars.
  //echo $search."999";
}
                                            //$date1="2016-0-26";
                                                           if (preg_match("@([0-9]{1,2})/([0-9]{1,2})/([0-9]{4})@", $date1, $regs)) { 

                                                            $from_unix_time = mktime(0, 0, 0, $regs[2], $regs[1], $regs[3]);
                                                            $day_before = strtotime("yesterday", $from_unix_time);
                                                            $formatted = date('Y-m-d', $day_before);
                                                           // echo $formatted."   dasd ";
                                                            } 
                                                        else if (preg_match("@([0-9]{1,2}) ([0-9]{1,2}) ([0-9]{4})@", $date1, $regs)) {  
                                                            $from_unix_time = mktime(0, 0, 0, $regs[2], $regs[1], $regs[3]);
                                                            $day_before = strtotime("yesterday", $from_unix_time);
                                                            $formatted = date('Y-m-d', $day_before);
                                                           // echo $formatted."dfdfsd";
                                                                } 
                                                     else   { 
                                                        $date3 = strtotime($date1);
                                                     $formatted = date('Y-m-d', $date3);
                                                   //   echo $formatted;
                                                            //$formatted = "";
                                                         }
                                                       $date2 = date('Y-m-d', strtotime('-6 day', strtotime($formatted))); - 6;
                                                       //echo $date2;
                                                        $pieces2 = explode("-", $formatted);
                                                        $pieces1 = explode("-", $date2);
                                                                    $d1 = $pieces1[2];
                                                                    $d2 = $pieces2[2];
                                                                    $y1 = $pieces1[0];
                                                                    $y2 = $pieces2[0];
                                                                    $m1 =  $pieces1[1] - 1;
                                                                    $m2 = $pieces2[1] - 1;
                                                                    
                                                                    
                                                                   
  $csvFile = "https://www.quandl.com/api/v3/datasets/NSE/$c_name.csv?&start_date=$date2&end_date=$formatted&api_key=Y7iNs1yEoNkuGaVLyEz4";

$csv = readCSV($csvFile);
/*echo '<pre>';
print_r($csv);
echo '</pre>';*/
     for($i = 1 ;$i < sizeof($csv); $i++)     
     {   if($csv[$i])
        {
           $date = new DateTime($csv[$i][0]);
            $date_hl = $date->format('d M Y');

           $array_all[$total_data][0] = $date_hl;
             $array_all[$total_data][1] = round( $csv[$i][2] , 1)."  -  ".round( $csv[$i][3] , 1);
              $array_all[$total_data][2] = round( ($csv[$i][2] - $csv[$i][3]) , 1);
               $total_data = $total_data + 1;
        }
     }                                                                              
     
                                                          
           include("../db_connect.php");
            $sql = "SELECT c_name FROM `companies`";
           $result=mysqli_query($con,$sql);
        $n=mysqli_num_rows($result);
            if($n>0)
            {
                    while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
                   {
                       if($row != null)
                       {
                           $company_name[]= $row[0];
                       }
                   }
            }
    echo json_encode(array("a" => $array_all,"b" => $company_name));
function readCSV($csvFile){
    $file_handle = fopen($csvFile, 'r');
    while (!feof($file_handle) ) {
        $line_of_text[] = fgetcsv($file_handle);
       

    }
    fclose($file_handle);
    return $line_of_text;
}
?>