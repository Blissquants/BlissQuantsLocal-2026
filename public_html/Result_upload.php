<!doctype>
<html>
<head>
</head>
<body>
<?php
include 'header.php';
include 'db_connect.php';
include './db_connect_server.php';
require_once "PHPExcel-1.8/Classes/PHPExcel.php";

$alphabet = range('A', 'Z');

//echo $alphabet[7]; // returns D

		$tmpfname = "//192.168.119.24/tempBliss_192.168.105.174_spider/result/apr_2016_times.xlsx";
		$excelReader = PHPExcel_IOFactory::createReaderForFile($tmpfname);
		$excelObj = $excelReader->load($tmpfname);
		$worksheet = $excelObj->getSheet(0);
		$lastRow = $worksheet->getHighestRow();
	$format = 'yyyy-mm-dd';	
		echo "<table class='table'>";
		for ($row = 1; $row <= $lastRow; $row++) {
                    //for($j = 0 ; $j < 26; $j+=4)
                    //{
                    if($worksheet->getCell('B'.$row)->getValue()){
			 echo "<tr><td>";
                         $name = $worksheet->getCell('B'.$row)->getValue();
                        
                             echo $name;
                         
                          echo "</td><td>";
                          $d_name = $worksheet->getCell('C'.$row)->getFormattedValue();                          
			  echo $d_name;                         
                          echo "</td><td>";
                        
                         $date = date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP(trim(utf8_decode($worksheet->getCell('D'.$row)->getCalculatedValue())," \t\n\r\0\x0B\xA0")));
                         echo $date;
                         
			
                          echo "</td><td>";
                          $time = trim(iconv("UTF-8","ISO-8859-1",$worksheet->getCell('E'.$row)->getFormattedValue())," \t\n\r\0\x0B\xA0");
                        echo $time;
                          echo "</td><tr>";
                          $rs =  mysqli_query($con,"INSERT INTO `earning2` VALUES (DEFAULT,'$name','$d_name','$date','$time','','','','','','','','','','','','','','','') ON DUPLICATE KEY UPDATE time = '$time' ");
        
                         //$rs = mysqli_query($con, "INSERT INTO economic_data (id,event,date,time,actual,forecast,previous) values (DEFAULT,'$event','$date','$time','$actual','$forecast','$previous') ON DUPLICATE KEY UPDATE time = '$time', actual = '$actual',forecast = '$forecast',previous = '$previous'  ");
                         //$rs = mysqli_query($con_server, "INSERT INTO economic_data (id,event,date,time,actual,forecast,previous) values (DEFAULT,'$event','$date','$time','$actual','$forecast','$previous') ON DUPLICATE KEY UPDATE time = '$time', actual = '$actual',forecast = '$forecast',previous = '$previous'  ");
                          
                    }
                   
		}
		echo "</table>";
            if(!$rs)
            {
                mysqli_error($con);
            }
           
                     //  ON DUPLICATE KEY UPDATE time = '$time', actual = '$actual',forecast = '$forecast',previous = '$previous'  
?>

</body>
</html>