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
//Had to change this path to point to IOFactory.php.
  //Do not change the contents of the PHPExcel-1.8 folder at all.
$con_historical=mysqli_connect("192.168.119.24","root","","bliss_future");
  //Use whatever path to an Excel file you need.
 //$inputFileName = "//192.168.119.24/tempBliss_192.168.105.174_spider/Equity/ADANIENT.XLS";
  //$inputFileName = "ACC.XLS";
  $today = date('Y-m-d');;
                 
$one_year_before = date('Y-m-d', strtotime('-365 days', strtotime($today)));;
echo $one_year_before;
$Nifty;
$l = 0;
  $sql ="SELECT date,close FROM `NIFTY` WHERE date between '$one_year_before' and '$today'";
  $result_beta=mysqli_query($con_historical,$sql);
            $n_beta=mysqli_num_rows($result_beta);
                if($n_beta>0)
                  {
                    while($row_scrip=mysqli_fetch_row($result_beta))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row_scrip != null)
                        {//echo serialize($row);
                              $NIFTY_date[] = $row_scrip[0];
                            //    $NIFTY[] = $row_scrip[1];
                              $NIFTY_value[] = $row_scrip[1];
                          if($l != 0)
                            $NIFTY[] = ($row_scrip[1] - $NIFTY_value[$l - 1])/$NIFTY_value[$l - 1]*100;
                        //  echo "<tr> <td>".$row_scrip[0]."</td> <td>".$row_scrip[1]."</td> <td>".$NIFTY_date[$k]."</td> <td>".$NIFTY[$k]."</td>";
                          $l++;
                        }
                    }
                    $date1 = $NIFTY_date[0]; 
                    $last_date = $NIFTY_date[$l - 1];
                  }
   $sql = "SELECT * FROM `companies` order by c_name ASC";    
            
            $result_scrip=mysqli_query($con,$sql);
            $n_scrip=mysqli_num_rows($result_scrip);
                if($n_scrip>0)
                  {
                    while($row_scrip=mysqli_fetch_row($result_scrip))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row_scrip != null)
                        {//echo serialize($row);
                            $Script[] = $row_scrip[1];
                           $d_name[] = $row_scrip[2];
                           $sector[] = $row_scrip[4];
                        }
                    }
                  }
  //$Script=array("ADANIENT");
  
  
for($m=0;$m < sizeof($Script);$m++)
{$k = 0;
    $Script[$m] = rtrim($Script[$m]);
             $Script[$m] = ltrim($Script[$m]); 
 $sql ="SELECT date,close FROM `$Script[$m]` WHERE date between '$one_year_before' and '$today'";
    
    $result_beta=mysqli_query($con_historical,$sql);
            $n_beta=mysqli_num_rows($result_beta);
                if($n_beta>0)
                  {
                    while($row_scrip=mysqli_fetch_row($result_beta))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row_scrip != null)
                        {//echo serialize($row)
                         $equity_value[] = $row_scrip[1];
                            if($k != 0)
                            $equity[] = ($row_scrip[1] - $equity_value[$k - 1])/$equity_value[$k - 1]*100;
                        //  echo "<tr> <td>".$row_scrip[0]."</td> <td>".$row_scrip[1]."</td> <td>".$NIFTY_date[$k]."</td> <td>".$NIFTY[$k]."</td>";
                          $k++;
                        }
                    }
                  }
               
     if(isset($equity) && sizeof($equity) == sizeof($NIFTY))
     {$pre_close =   $equity_value[$k - 1]; 
    $beta =  Round(getCovariance ( $equity , $NIFTY ) / variance_sample   ($NIFTY),2);
   // echo sizeof($Nifty)." ".sizeof($equity);
    $rs =  mysqli_query($con,"INSERT INTO `beta` VALUES (DEFAULT,'$Script[$m]','','','$beta','$date1','$last_date','','','','','$pre_close')");
    echo "<tr><td>". $Script[$m]."</td><td></td><td>".$date1."</td><td>".$last_date."</td><td>".$beta."</td><td>".$pre_close."</td></tr>";
     }
   //  
   // $rs =  mysqli_query($con,"INSERT INTO `beta` VALUES (DEFAULT,'$Script[$m]','','','$beta','$date1','$last_date','','','','','$pre_close')");
    //  // echo "<br>".getCovariance ( $equity , $Nifty ) ;
  //echo "<br>".variance_sample ($Nifty);
    // unset($NIFTY);
     unset($equity);
     //unset($NIFTY_date);
     unset($equity_value);
}
    echo '</table>';
     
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