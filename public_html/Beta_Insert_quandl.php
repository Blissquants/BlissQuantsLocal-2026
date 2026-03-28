<!doctype html>
<?php
include("header.php");
include("./db_connect.php");
?>
 <html>
  <head>
    <title> BlissQuants - Delta Hedging | Fund Management </title>
    <link href="css/BlissVol.css" rel="stylesheet">    
    <script src="js/jquery-ui.js"></script>    
      <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
               
		<script type="text/javascript" language="javascript" src="js/jquery.js"></script>
                   <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>
     
        <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">    
    <script src="js/dateformat.js"></script>
   
     <style>
       .table{
             text-align: left;
         }
          .table-bordered{
             border:1px solid transparent;
         }
         .table-bordered > thead > tr > th{
    border:1px solid black;
}
table.table-bordered > tbody > tr > td{
    border:1px solid black;
}
   /*css resolution setting*/
        @media (min-width: 800px) and (max-width: 1100px) 
        {                
             .nav-pills > li > a{     
                width: 100%;
                background-color:  #474545;
                margin-bottom: 3px;
              color: white!important;
                font-size: 10px;
                text-align: left;    
                -webkit-transition: all .5s ease-in-out;
                -moz-transition: all .5s ease-in-out;     
                }
                 .navbar-nav > li
                 {        
                    background-color: #474545;
                    font-family: bold;
                    margin-left: 0.25%;
                    font-size: 12px;
                 }
                .footer1
                {    
                    position: relative;
                    padding-top: 200px;
                }         
            }
 @media  (min-width: 320px) and (max-width: 800px) { 
              
             .nav-pills > li > a{     
                width: 100%;
                background-color:  #474545;
                margin-bottom: 3px;
              color: white!important;
                font-size: 10px;
                text-align: left;    
                -webkit-transition: all .5s ease-in-out;
                -moz-transition: all .5s ease-in-out;     
                }
                .navbar-nav > li{        
                    background-color: #474545;
                   font-family: bold; 
                    margin-left: 0.25%;
                    font-size: 12px;
                }
      .footer1{    
            position: relative;
            padding-top: 200px;     
      }      
}   
   
     </style>  
  </head>
    <body  onload="range_sel('week');">   <!-- by default load 1 day data -->  
      <div class="row wrap">    
      <div id="chartdiv_vol"></div>
      
           
             <div class="col-lg-2 col-md-2 col-sm-2">
           <div class="navbar-header">
                        <button type="button" class="navbar-toggle  btn-lg" data-toggle="collapse" data-target=".bliss-data-menu">
                            <span class="title_all">Data-Menu</span><span class="glyphicon glyphicon-th"></span>
                        </button>
                    </div> 
           <div class="bliss-data-menu">
             
                <ul class="nav nav-stacked nav-pills">                  
                    <li><a  href="BlissIVHighLow.php" class="active">Implied Volatality</a></li> 
                    <li><a href="get_collar.php">Live Strategy</a></li>
                    <li><a  href="Bliss_Daily_Data_Display.php">Daily M2M</a></li>
                    <li><a href="Imbalance_vol_spread.php" >Extra</a></li>
                </ul>  

           </div>
      </div>
            
               
<div class="col-lg-9 col-md-9 col-sm-9 text-center "> 
    
             <span  class="small_font pull-right" id="last_update" style="color:white"></span>
                
             <ul class="nav nav-tabs">
                  <
                  <li class="active" > <a href="Blissvegagame.php" > Beta </a></li>
            </ul>
                     <div >
            
			<table id="vol-table" class=" table table-striped text-center table-bordered" >
					<thead>
						<tr>
							<th class="col-lg-2">Stock</th>
                                                        <th class="col-lg-2">Sector</th>
                                                        <th class="col-lg-2">Daily change</th>
							<th class="col-lg-2">Nifty Beta</th>
							
							<th class="col-lg-2">Duration</th>
                                                      
							
						




            
<?php
 include('PHPExcel-1.8/Classes/PHPExcel/IOFactory.php');

  //Use whatever path to an Excel file you need.
 //$inputFileName = "//192.168.119.24/tempBliss_192.168.105.174_spider/Equity/ADANIENT.XLS";
  //$inputFileName = "ACC.XLS";
  
   $inputFileName = '//192.168.119.24/tempBliss_192.168.105.174_spider/spiderdata/Equity/NIFTY.XLS';

  try {
    $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
    $objReader = PHPExcel_IOFactory::createReader($inputFileType);
    $objPHPExcel = $objReader->load($inputFileName);
  } catch (Exception $e) {
    die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME) . '": ' . 
        $e->getMessage());
  }

  $sheet = $objPHPExcel->getSheet(0);
  $highestRow = $sheet->getHighestRow();
  $highestColumn = $sheet->getHighestColumn();
$row = $highestRow - 250; 
//echo  $highestRow;
 // for ($row = $highestRow - 220; $row <= $highestRow; $row++) { 
    $rowData_nifty = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $highestRow, 
                                    null, true, false);
   for($i = sizeof($rowData_nifty) - 1; $i > 0 ;$i--)
    {
        if($k > 0)
        {//$close_value = $rowData[$k][4];
          // if(strlen( $close_value ) > 2)
           // {
            
                $UNIX_DATE = ($rowData[$k][0] - 25569) * 86400;
                $date1 = gmdate("Y-m-d", $UNIX_DATE);
                $UNIX_DATE = ($rowData_nifty[$i][0] - 25569) * 86400;
                $date2 = gmdate("Y-m-d", $UNIX_DATE);
               
               if($rowData[$k - 1][4] != 0 && $rowData_nifty[$i - 1][4] !=0)
              { //." ".$rowData_nifty[$i][4]."<br>";
                $equity[]=number_format(($rowData[$k][4] - $rowData[$k - 1][4])/($rowData[$k - 1][4] * 100),20) ;
                $Nifty[]=number_format(($rowData_nifty[$i][4] - $rowData_nifty[$i - 1][4])/($rowData_nifty[$i - 1][4] * 100),20) ;
              // echo     number_format(($rowData[$k][4] - $rowData[$k - 1][4])/($rowData[$k - 1][4] * 100),20)."<br>" ;
               // $j++;
               }
           //}
           $k--;
        }
         
    }
  $Script=array("SBIN");
  $today = date('Y-m-d');;
  $time = strtotime("-1 year", strtotime($today));
  $pre_date = date("Y-m-d", $time);
  
for($m=0;$m < sizeof($Script);$m++)
{//echo $today;
//echo " ".$pre_date;
    
//$inputFileName = "//192.168.119.24/tempBliss_192.168.105.174_spider/spiderdata/Equity/$Script[$m].XLS";
/* $files1 = scandir($file_path3);
 echo  $files1;*/
/*if (file_exists($inputFileName)) {
  try {
    $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
    $objReader = PHPExcel_IOFactory::createReader($inputFileType);
   $objReader->setReadDataOnly(true);
    $objPHPExcel = $objReader->load($inputFileName);
  } catch (Exception $e) {
    die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME) . '": ' . 
        $e->getMessage());
  }

  $sheet = $objPHPExcel->getSheet(0);
  $highestRow = $sheet->getHighestDataRow();
 // $highestRow = PHPExcel_Cell::columnIndexFromString($highestRow);
  $highestColumn = $sheet->getHighestColumn();
$row = $highestRow - 250; 
echo $highestRow;
 // for ($row = $highestRow - 220; $row <= $highestRow; $row++) { 
    $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $highestRow, 
                                    null, true, false);
  
   */
    //$rowData = array_map("unserialize", array_unique(array_map("serialize",$rowData))); //remove unique value
   // $value = "";
//$rowData = array_filter($rowData, function($x) use ($value) { return $x[1] != $value; });
//$rowData = remove_elm($rowData, 0, $value);

 // $rowData = removeElementWithValue($rowData, 1, N);
//$result = array_unique($rowData);
//sort($filtered_array); // to reindex
 //echo serialize($rowData);
   // $rowData = array_filter($rowData, 'strlen'); 
  //  $maxCell = $sheet->getHighestRowAndColumn();
//$data = $sheet->rangeToArray('A1:' . $maxCell['column'] . $maxCell['row']);
   // echo $maxCell['column']." ".$maxCell['row'];
   
 //echo serialize($rowData_nifty);
    //Prints out data in each row.
    //Replace this with whatever you want to do with the data.
   
    $equity;
    $Nifty;
    $beta = 0;
    $j= 0;
    $equity = get_spot_high_low($Script[0],$pre_date,$today);
    $Nifty = get_spot_high_low("CNX_NIFTY",$pre_date,$today);
    $equity_date = get_spot_date($Script[0],$pre_date,$today);
    $Nifty_date = get_spot_date("CNX_NIFTY",$pre_date,$today);
    


  /*  $k = sizeof($rowData) - 1;
   // echo "<br>".$k." size of array";
     $UNIX_DATE = ($rowData[$k][0] - 25569) * 86400;               
    $last_date = gmdate("Y-m-d", $UNIX_DATE);
     $pre_close = $rowData[$k][4];
     echo sizeof($rowData_nifty);
    for($i = sizeof($rowData_nifty) - 1; $i > 0 ;$i--)
    {
        if($k > 0)
        {//$close_value = $rowData[$k][4];
          // if(strlen( $close_value ) > 2)
           // {
            
                $UNIX_DATE = ($rowData[$k][0] - 25569) * 86400;
                $date1 = gmdate("Y-m-d", $UNIX_DATE);
                $UNIX_DATE = ($rowData_nifty[$i][0] - 25569) * 86400;
                $date2 = gmdate("Y-m-d", $UNIX_DATE);
               
               if($rowData[$k - 1][4] != 0 && $rowData_nifty[$i - 1][4] !=0)
              { //." ".$rowData_nifty[$i][4]."<br>";
                $equity[]=number_format(($rowData[$k][4] - $rowData[$k - 1][4])/($rowData[$k - 1][4] * 100),20) ;
                $Nifty[]=number_format(($rowData_nifty[$i][4] - $rowData_nifty[$i - 1][4])/($rowData_nifty[$i - 1][4] * 100),20) ;
              // echo     number_format(($rowData[$k][4] - $rowData[$k - 1][4])/($rowData[$k - 1][4] * 100),20)."<br>" ;
               // $j++;
               }
           //}
           $k--;
        }*/
         
    echo sizeof($Nifty);
    echo sizeof($equity);
 
$beta =  Round(getCovariance ( $equity , $Nifty ) / variance_sample   ($Nifty),2);
   // echo sizeof($Nifty)." ".sizeof($equity);
    echo "<tr><td>". $Script[$m]."</td><td>".$equity[5]."</td><td></td><td>".$beta."</td><td>".$pre_date."</td></tr>";
    
     //$rs =  mysqli_query($con,"INSERT INTO `beta` VALUES (DEFAULT,'$Script[$m]','','','$beta','$date1','$last_date','','','','','$pre_close')");
    // echo "<br>".getCovariance ( $equity , $Nifty ) ;
  //echo "<br>".variance_sample ($Nifty);
     unset($Nifty);
     unset($equity);
  
}

    echo '</table>';
  function get_spot_high_low($scrip,$startdate,$date)
{//https://www.quandl.com/api/v3/datasets/NSE/TATAMOTORS.csv?api_key=Y7iNs1yEoNkuGaVLyEz4&start_date=2017-05-08&end_date=2017-10-08
        $csvFile = "https://www.quandl.com/api/v3/datasets/NSE/$scrip.csv?&api_key=Y7iNs1yEoNkuGaVLyEz4&start_date='$startdate'&end_date='$date'";
$total_data = 0;
$max = 0 ;
$min = 0;
 $closing_array = array();
$csv = readCSV($csvFile);
if($csv)
    {
    for($i = 1 ;$i < sizeof($csv); $i++)     
         {   if($csv[$i])
            {
               //$date = $date;
                //$date_hl = $date->format('d M Y');
            /*    $date_hl = $date;
               $array_all[$total_data][0] = $csv[$i][0];
                 $array_all[$total_data][1] = round( $csv[$i][1] , 1);
                  $array_all[$total_data][2] = round( $csv[$i][2] , 1);
                    $array_all[$total_data][3] = round( $csv[$i][3] , 1);*/
                   $closing_array[] = $csv[$i][4];
                  // $array_all[$total_data][5] = round( $csv[$i][5] , 1);
                //   $total_data = $total_data + 1;

            }
         }  
         return  $closing_array;

    }
}  
 function get_spot_date($scrip,$startdate,$date)
{//https://www.quandl.com/api/v3/datasets/NSE/TATAMOTORS.csv?api_key=Y7iNs1yEoNkuGaVLyEz4&start_date=2017-05-08&end_date=2017-10-08
        $csvFile = "https://www.quandl.com/api/v3/datasets/NSE/$scrip.csv?&api_key=Y7iNs1yEoNkuGaVLyEz4&start_date='$startdate'&end_date='$date'";
$total_data = 0;
$max = 0 ;
$min = 0;
 $closing_array = array();
$csv = readCSV($csvFile);
if($csv)
    {
    for($i = 1 ;$i < sizeof($csv); $i++)     
         {   if($csv[$i])
            {
               //$date = $date;
                //$date_hl = $date->format('d M Y');
            /*    $date_hl = $date;
               $array_all[$total_data][0] = $csv[$i][0];
                 $array_all[$total_data][1] = round( $csv[$i][1] , 1);
                  $array_all[$total_data][2] = round( $csv[$i][2] , 1);
                    $array_all[$total_data][3] = round( $csv[$i][3] , 1);*/
                   $closing_array[] = $csv[$i][0];
                  // $array_all[$total_data][5] = round( $csv[$i][5] , 1);
                //   $total_data = $total_data + 1;

            }
         }  
         return  $closing_array;

    }
}  
 // }
/*$start = microtime(true);
include 'excel_reader\excel_reader.php';       // include the class
$excel = new PhpExcelReader; 
// creates object instance of the class
 //$file_path = "07MARCH2014_0130pm.xls";

$ex_date;
ini_set('max_execution_time', 300);
 $file_path3 = "//192.168.119.24/tempBliss_192.168.105.174_spider/temp_vol";
 $file_path2 = "ACC.XLS";
 
$excel->read($file_path2);
// reads and stores the excel file data
//$sheet_name = serialize($file_path);
$count = 0;
$i=0;
      
if(isset($excel->sheets[0]))
$arr1 = $excel->sheets[0]['cells'];
else 
$arr1 = $excel->sheets[1]['cells'];

echo serialize($arr1);*/
function readCSV($csvFile){
    $file_handle = fopen($csvFile, 'r');
    while (!feof($file_handle) ) {
        $line_of_text[] = fgetcsv($file_handle);
    }
    fclose($file_handle);
    return $line_of_text;
}
    function remove_elm($arr, $key, $val, $within = FALSE) {
    foreach ($arr as $i => $array)
            if ($within && stripos($array[$key], $val) !== FALSE && (gettype($val) === gettype($array[$key])))
                unset($arr[$i]);
            elseif ($array[$key] === $val)
                unset($arr[$i]);

    return array_values($arr);
}
  function variance_sample ($a)
{
  //variable and initializations
  $the_variance = 0.0;
  $the_mean = 0.0;
  $the_array_sum = array_sum($a); //sum the elements
  $number_elements = count($a); //count the number of elements

  //calculate the mean
  $the_mean = $the_array_sum / $number_elements;

  //calculate the variance
  for ($i = 0; $i < $number_elements; $i++)
  {
    //sum the array
    $the_variance = $the_variance + ($a[$i] - $the_mean) * ($a[$i] - $the_mean);
  }

  $the_variance = $the_variance / ($number_elements - 1.0);

  //return the variance
  return $the_variance;
}
   function getCovariance( $valuesA, $valuesB )
{
  $countA = count($valuesA);
  $countB = count($valuesB);
  if ( $countA != $countB ) {
    trigger_error( 'Arrays with different sizes: countA='. $countA .', countB='. $countB, E_USER_WARNING );
    return false;
  }

  if ( $countA < 0 ) {
    trigger_error( 'Empty arrays', E_USER_WARNING );
    return false;
  }

  // Use library function if available
  if ( function_exists( 'stats_covariance' ) ) {
    return stats_covariance( $valuesA, $valuesB );
  }

  $meanA = array_sum( $valuesA ) / floatval( $countA );
  $meanB = array_sum( $valuesB ) / floatval( $countB );
  $add = 0.0;

  for ( $pos = 0; $pos < $countA; $pos++ ) {
    $valueA = $valuesA[ $pos ];
    if ( ! is_numeric( $valueA ) ) {
      trigger_error( 'Not numerical value in array A at position '. $pos .', value='. $valueA, E_USER_WARNING );
      return false;
    }

    $valueB = $valuesB[ $pos ];
    if ( ! is_numeric( $valueB ) ) {
      trigger_error( 'Not numerical value in array B at position '. $pos .', value='. $valueB, E_USER_WARNING );
      return false;
    }

    $difA = $valueA - $meanA;
    $difB = $valueB - $meanB;
    $add += ( $difA * $difB );
  } // for

  return $add / floatval( $countA );
}
?>
            </tr>
        </thead>
    </table>
</div>
         
           
       
</div>
      <br><br>
            
 
        </div>
       <?php
include("html/footer.html");    
?>
    </body>
</html>