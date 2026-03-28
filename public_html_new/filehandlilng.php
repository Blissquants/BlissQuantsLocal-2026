<?php

$total_data =0;
$array_all = array(array());


function readCSV($csvFile){
    $file_handle = fopen($csvFile, 'r');
    while (!feof($file_handle) ) {
        $line_of_text[] = fgetcsv($file_handle);
       

    }
    fclose($file_handle);
    return $line_of_text;
}


// Set path to CSV file

 //for(i=1,i<size($Value));


//open file to read 
/*$fp = @fopen($filename, 'r'); 

// Add each line to an array
if ($fp) {
   $array = explode("\n", fread($fp, filesize($filename)));
   echo $array;
}

//close the file
@fclose($fp);
*/

 /*if (($handle = fopen($filename, "r")) !==FALSE) // a,b,c  == start date,month, year, g = d means day,w=week,m==month,y=year, d,e,f = last date,month, year            
                                                           
{
                                                            // Set the parent array key to 0
                                                            $key = 0;
                                                            // While there is data available loop through unlimited times (0) using separator (,)
                                                            while (($data = fgetcsv($handle, 0, ",")) !==FALSE) {
                                                                // Count the total keys in each row
                                                                $c = count($data);
                                                             echo $data;
                                                                /*If ($key != 0) {
                                                                      $date = new DateTime($data[0]);
                                                                    $date_hl = $date->format('d M Y');
                                                                    
                                                                   $array_all[$total_data][0] = $date_hl;
                                                                     $array_all[$total_data][1] = round( $data[2] , 1)."-".round( $data[3] , 1);
                                                                      $array_all[$total_data][2] = round( ($data[2] - $data[3]) , 1);
                                                                       $total_data = $total_data + 1;
                                                                      }*/

   /*                                                                                             $key++;
                                                                                              
                                                                                                
                                                                                            } // end while
                                                                                         $ch;
                                                                $o;
                                                                $h;
                                                                $l;
                                                                $c;
                                                                $p;


                                                                                    // Close the CSV file
                                                                                fclose($handle);
                                                                                } // en

     */                                           

$total_data =0;
$array_all = array(array());
$data=$_POST['ar_data'];
$search=$data['c_name2'];
$date1=$data['date1'];
//$search="DISHTV";
//$date1="2016-08-10";

     if($search == 'nifty' || $search == 'NIFTY')
            {
                $search='^NSEI';
                 $c_name = $search;//".NS";
            }
 else {
        $c_name = $search.".NS";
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
                                                                    
                                                                    
                                                             /*       if (($handle = fopen("http://ichart.finance.yahoo.com/table.csv?s=$c_name&d=$m2&e=$d2&f=$y2&g=d&a=$m1&b=$d1&c=$y1&ignore=.csv", "r")) !==FALSE) // a,b,c  == start date,month, year, g = d means day,w=week,m==month,y=year, d,e,f = last date,month, year            
                                                              {
                                                            // Set the parent array key to 0
                                                            $key = 0;
                                                            // While there is data available loop through unlimited times (0) using separator (,)
                                                            while (($data = fgetcsv($handle, 0, ",")) !==FALSE) {
                                                                // Count the total keys in each row
                                                                $c = count($data);
                                                              //  print  $c . "<BR>"; 
                                                                //Populate the array
                                                                If ($key != 0) {
                                                                      $date = new DateTime($data[0]);
                                                                    $date_hl = $date->format('d M Y');
                                                                    
                                                                   $array_all[$total_data][0] = $date_hl;
                                                                     $array_all[$total_data][1] = round( $data[2] , 1)."-".round( $data[3] , 1);
                                                                      $array_all[$total_data][2] = round( ($data[2] - $data[3]) , 1);
                                                                       $total_data = $total_data + 1;
                                                                      }
                                                                                                $key++;
                                                                                              
                                                                                                //passing value to array
                                                                                            } // end while
                                                                                          //  echo serialize($arrCSV);

                                                                                         //  echo json_encode($arrCSV,JSON_NUMERIC_CHECK);
                                                                $ch;
                                                                $o;
                                                                $h;
                                                                $l;
                                                                $c;
                                                                $p;


                                                                                    // Close the CSV file
                                                                                fclose($handle);
                                                                                } // end if*/
                                                                                
$csvFile = 'https://www.quandl.com/api/v3/datasets/NSE/arvind.csv?&start_date=2017-06-01&end_date=2017-06-06&api_key=Y7iNs1yEoNkuGaVLyEz4';

$csv = readCSV($csvFile);
echo '<pre>';
print_r($csv);
echo '</pre>';
     for($i = 1 ;$i < sizeof($csv); $i++)     
     {          if($csv[$i])
     {
                                                        $date = new DateTime($csv[$i][0]);
                                                                    $date_hl = $date->format('d M Y');
                                                                    
                                                                   $array_all[$total_data][0] = $date_hl;
                                                                     $array_all[$total_data][1] = round( $csv[$i][2] , 1)."-".round( $csv[$i][3] , 1);
                                                                      $array_all[$total_data][2] = round( ($csv[$i][2] - $csv[$i][3]) , 1);
                                                                       $total_data = $total_data + 1;
     
     }                                           
     }
                                                                                /*
 *  * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 
 */
                                                          
            
                                                                                 echo json_encode(array("a" => $array_all));

?>