<?php
//set_error_handler("sqlErrorHandler");
//set_time_limit(12000);
//excel reader file for import data from excel
/*include 'public_html\excel_reader\excel_reader.php';       // include the class
include("public_html/header.php");*/

        date_default_timezone_set('Asia/Kolkata');
//$excel = new PhpExcelReader;   
// creates object instance of the class
 require_once "public_html/PHPExcel-1.8/Classes/PHPExcel.php";
 //taking file name
//$file_path = $_FILES["files"]["name"]; //only .xls is recieved
//declaration
$ex_date;
$n=0;
$market_time = "15:30:00";

$affected_row = 0; 
 $affected_row_server = 0;
//setting maximum execution time 
 $tmpfname = "//192.168.119.24/tempBliss_192.168.105.174_spider/result/Result_original.xlsx";
		$excelReader = PHPExcel_IOFactory::createReaderForFile($tmpfname);
		$excelObj = $excelReader->load($tmpfname);
		$worksheet = $excelObj->getSheet(0);
		$lastRow = $worksheet->getHighestRow();
	$format = 'yyyy-mm-dd';	
        $affected_row = 0;
      //  echo serialize($worksheet);
		echo "<table class='table'>";
                /* here we have create 3 for loop because of an error mysql has gone away */
   include('public_html/db_connect.php');
        include('public_html/db_connect_server.php');             
		for ($row = 1; $row <= 70; $row++) {
   
    if($worksheet->getCell('D'.$row)->getFormattedValue() != ""){
			 echo "<tr><td>";
			$c_name1 =  $worksheet->getCell('B'.$row)->getValue();
                         $c_name1 = rtrim(ltrim(strtolower($c_name1)));
                                            
                        echo $c_name1;
			 echo "</td><td>";
                          $name = $worksheet->getCell('C'.$row)->getFormattedValue();                          
			  echo $name;                         
                          echo "</td><td>";
                         $date = $worksheet->getCell('D'.$row)->getFormattedValue();
                         if( $date != "")
                         {
                             $date = date("Y-m-d",  strtotime($date));
			 echo $date;
                        
                         }
                         else{
                             
                             echo $date."_not";
                         }
                                                  
                          echo "</td></tr>";
       // echo $c_name1." new data upload <br>";
                          if( $date != "")
                         {//echo "saef";
         $result1 = mysqli_query($con,"SELECT * FROM earning2 WHERE name = '$c_name1' And time = '00:00:00' and date = '$date'");
        if( mysqli_num_rows($result1) < 1) 
        {         //0 is inserted bcoz it not taking blank value   
           
            $rs =  mysqli_query($con,"INSERT INTO `earning2`  VALUES (Default,'$c_name1','$name','$date','00:00:00','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0') ON DUPLICATE KEY UPDATE time = '00:00:00'");
     $rs =  mysqli_query($con_server,"INSERT INTO `earning2`  VALUES (Default,'$c_name1','$name','$date','00:00:00','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0') ON DUPLICATE KEY UPDATE time = '00:00:00'");
            
           // echo "inserted";            
        }
        else
        {
            // echo mysqli_ping ( $con );
            //echo mysqli_ping ( $con_server );
            
         $rs =  mysqli_query($con,"UPDATE earning2 SET d_name = '$name', date = '$date' WHERE name = '$c_name1' And time = '00:00:00'");
            $rs =  mysqli_query($con_server,"UPDATE earning2 SET d_name = '$name', date = '$date' WHERE name = '$c_name1' And time = '00:00:00'");
        //   echo "updated";
        }     
        $affected_row = $affected_row +   mysqli_affected_rows($con); 
 $affected_row_server = $affected_row_server +   mysqli_affected_rows($con_server);
                         }
    }


}
 mysqli_close($con);
         mysqli_close($con_server);
  include('public_html/db_connect.php');
        include('public_html/db_connect_server.php');             
		for ($row = 70; $row <= 140; $row++) {
   
    if($worksheet->getCell('D'.$row)->getFormattedValue() != ""){
			 echo "<tr><td>";
			$c_name1 =  $worksheet->getCell('B'.$row)->getValue();
                         $c_name1 = rtrim(ltrim(strtolower($c_name1)));
                                            
                        echo $c_name1;
			 echo "</td><td>";
                          $name = $worksheet->getCell('C'.$row)->getFormattedValue();                          
			  echo $name;                         
                          echo "</td><td>";
                         $date = $worksheet->getCell('D'.$row)->getFormattedValue();
                         if( $date != "")
                         {
                             $date = date("Y-m-d",  strtotime($date));
			 echo $date;
                        
                         }
                         else{
                             
                             echo $date."_not";
                         }
                                                  
                          echo "</td></tr>";
       // echo $c_name1." new data upload <br>";
                          if( $date != "")
                         {//echo "saef";
         $result1 = mysqli_query($con,"SELECT * FROM earning2 WHERE name = '$c_name1' And time = '00:00:00' and date = '$date'");
        if( mysqli_num_rows($result1) < 1) 
        {         //0 is inserted bcoz it not taking blank value   
           
            $rs =  mysqli_query($con,"INSERT INTO `earning2`  VALUES (Default,'$c_name1','$name','$date','00:00:00','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0') ON DUPLICATE KEY UPDATE time = '00:00:00'");
     $rs =  mysqli_query($con_server,"INSERT INTO `earning2`  VALUES (Default,'$c_name1','$name','$date','00:00:00','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0') ON DUPLICATE KEY UPDATE time = '00:00:00'");
            
           // echo "inserted";            
        }
        else
        {
            // echo mysqli_ping ( $con );
            //echo mysqli_ping ( $con_server );
            
         $rs =  mysqli_query($con,"UPDATE earning2 SET d_name = '$name', date = '$date' WHERE name = '$c_name1' And time = '00:00:00'");
            $rs =  mysqli_query($con_server,"UPDATE earning2 SET d_name = '$name', date = '$date' WHERE name = '$c_name1' And time = '00:00:00'");
        //   echo "updated";
        }     
        $affected_row = $affected_row +   mysqli_affected_rows($con); 
 $affected_row_server = $affected_row_server +   mysqli_affected_rows($con_server);
                         }
    }


}
 mysqli_close($con);
         mysqli_close($con_server);
  include('public_html/db_connect.php');
        include('public_html/db_connect_server.php');             
		for ($row = 140; $row <= $lastRow; $row++) {
   
    if($worksheet->getCell('D'.$row)->getFormattedValue() != ""){
			 echo "<tr><td>";
			$c_name1 =  $worksheet->getCell('B'.$row)->getValue();
                         $c_name1 = rtrim(ltrim(strtolower($c_name1)));
                                            
                        echo $c_name1;
			 echo "</td><td>";
                          $name = $worksheet->getCell('C'.$row)->getFormattedValue();                          
			  echo $name;                         
                          echo "</td><td>";
                         $date = $worksheet->getCell('D'.$row)->getFormattedValue();
                         if( $date != "")
                         {
                             $date = date("Y-m-d",  strtotime($date));
			 echo $date;
                        
                         }
                         else{
                             
                             echo $date."_not";
                         }
                                                  
                          echo "</td></tr>";
       // echo $c_name1." new data upload <br>";
                          if( $date != "")
                         {//echo "saef";
         $result1 = mysqli_query($con,"SELECT * FROM earning2 WHERE name = '$c_name1' And time = '00:00:00' and date = '$date'");
        if( mysqli_num_rows($result1) < 1) 
        {         //0 is inserted bcoz it not taking blank value   
           
            $rs =  mysqli_query($con,"INSERT INTO `earning2`  VALUES (Default,'$c_name1','$name','$date','00:00:00','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0') ON DUPLICATE KEY UPDATE time = '00:00:00'");
     $rs =  mysqli_query($con_server,"INSERT INTO `earning2`  VALUES (Default,'$c_name1','$name','$date','00:00:00','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0') ON DUPLICATE KEY UPDATE time = '00:00:00'");
            
           // echo "inserted";            
        }
        else
        {
            // echo mysqli_ping ( $con );
            //echo mysqli_ping ( $con_server );
            
         $rs =  mysqli_query($con,"UPDATE earning2 SET d_name = '$name', date = '$date' WHERE name = '$c_name1' And time = '00:00:00'");
            $rs =  mysqli_query($con_server,"UPDATE earning2 SET d_name = '$name', date = '$date' WHERE name = '$c_name1' And time = '00:00:00'");
        //   echo "updated";
        }     
        $affected_row = $affected_row +   mysqli_affected_rows($con); 
 $affected_row_server = $affected_row_server +   mysqli_affected_rows($con_server);
                         }
    }
                }
if($affected_row == 0)
            {
                $status = "unchanged";
            }
            else{
                $status = "changed";
            }
            if($affected_row_server == 0)
            {
                $status_server = "unchanged";
            }
            else{
                $status_server = "changed";
            }
$date_stamp = date('Y-m-d H:i:s');
       // $rs = mysqli_query($con, "INSERT INTO `bliss_upload_status` values (DEFAULT,'NSE_data_local','$status','$affected_row','$date_stamp')");
         //      $rs = mysqli_query($con, "INSERT INTO `bliss_upload_status` values (DEFAULT,'NSE_data_server','$status_server','$affected_row_server','$date_stamp')  ");
    $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status',num_row_change = '$affected_row',date = '$date_stamp' where table_name = 'result_data_local'");
              $rs = mysqli_query($con, "UPDATE `bliss_upload_status` SET status = '$status_server',num_row_change = '$affected_row_server',date = '$date_stamp' where table_name = 'result_data_server'");
            
               
   


   $rs1 =  mysqli_query($con,"UPDATE earning2,
(
SELECT name, Max( Abs( changes ) ) AS maxDateForUser
FROM earning2
GROUP BY name
)t
SET max_change = t.maxDateForUser WHERE earning2.name = t.name");
   
   $rs2 = mysqli_query($con,"UPDATE earning2,
(
SELECT name, Min( Abs( movement ) ) AS minmovForUser
FROM earning2  where movement <> 0
GROUP BY name
)t
SET min_Movement = ROUND(t.minmovForUser,1) WHERE earning2.name = t.name") ;

	$rs3 = mysqli_query($con,"UPDATE earning2,
(
SELECT name, Max( Abs( movement ) ) AS maxmovForUser
FROM earning2  where movement <> 0
GROUP BY name
)t
SET max_Movement = ROUND(t.maxmovForUser,1) WHERE earning2.name = t.name");
    if($rs1 || $rs2 || $rs3 )
        {
         echo "succesfull";
        }
        else
        {
          echo " error";
        } 
        mysqli_close($con);
         mysqli_close($con_server);
		
/*function convertTime($dec)
{
    // we're given hours, so let's get those the easy way
    $hr = $dec * 24;
    $hours = floor($hr);
    $mt = $hr - $hours;
    $mt1 = $mt * 60;
    $minutes = floor($mt1);
    $sd = $mt1 - $minutes;
    $seconds = floor($sd * 60);
    
   /* // since we've "calculated" hours, let's remove them from the seconds variable
    $seconds -= $hours * 3600;
    // calculate minutes left
    $minutes = floor($seconds / 60);
    // remove those from seconds as well
    $seconds -= $minutes * 60;
    // return the time date HH:MM:SS
    return $hours.":".$minutes.":".$seconds;
}*/

?>