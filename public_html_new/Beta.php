<!doctype html>
<?php
include("header.php");
include("./db_connect.php");
error_reporting(0);
?>
 <html>
  <head>
    <title> BlissQuants - Delta Hedging | Fund Management </title>
    <link href="css/BlissVol.css" rel="stylesheet">    
    <script src="js/jquery-ui.js"></script>    
      <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
               
		<script type="text/javascript" language="javascript" src="js/jquery.js"></script>
                   <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>
     
       
    <script src="js/dateformat.js"></script>
     <script src="js/Blissbeta.js"></script>     
      <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">    
   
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
    <body  onload="range_sel();">   <!-- by default load 1 day data -->  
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
                    <li > <a href="BlissIVHighLow.php" > High Vol </a></li>
                    <li > <a href="BlissIVlowhigh.php" > Low Vol </a></li>
                    <li > <a href="Intraday_IV.php" > Intraday ATM </a></li>   
                    <li class="active" > <a href="beta.php" > Beta </a></li>
                    <li  > <a href="IV.php" > BlissVOL </a></li>
                    <li > <a href="BlissDelta_Data.php" > Delta Dashboard </a></li>
                    <li><form class="form-inline" role="form"> 
                          <div class="input-group">
                    <!-- USE TWITTER TYPEAHEAD JSON WITH API TO SEARCH -->
                    <input class="form-control control_color_1" id="search1" name="search" placeholder="Search for" onKeyUp ="range_sel('search')" required>
                   <!-- <span class="input-group-btn ">
                        <button  class="btn btn-default control_color_1"><i class="glyphicon glyphicon-search"></i></button>
                    </span>-->
                         </div>
                       
                     </form> </li>
            </ul>
               <?php
             if(isset($_SESSION['admin']) || $_SESSION['email'] == "vineetjain495@gmail.com")
                { ?>
                     <div >
            
			<table id="beta-table" class=" table table-striped text-center table-bordered" >
					<thead>
						<tr>
							<th class="col-lg-2">Stock</th>
                                                        <th class="col-lg-2">Sector</th>
                                                         <th class="col-lg-1">Prev closed Price</th>
                                                        <th class="col-lg-1">Daily Movement</th>
							<th class="col-lg-1">Beta 1 year Range</th>
							
							
                                                       <th class="col-lg-1">Oct-17 Quarter Beta</th>
							<th class="col-lg-1">July-17 Quarter Beta</th>
                                                         <th class="col-lg-1">April-17 Quarter Beta</th>
							<th class="col-lg-1">Jan-17 Quarter Beta</th>
						</tr>	
						</thead>
						




            
<?php

  
    /* $sql = "SELECT * FROM `beta` where to_date = (select to_date from `beta` order by id desc limit 1) order by sector ASC";    
            
            $result_scrip=mysqli_query($con,$sql);
            $n_scrip=mysqli_num_rows($result_scrip);
                if($n_scrip>0)
                  {
                    while($row=mysqli_fetch_row($result_scrip))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row != null)
                        {//echo serialize($row);
                            $sector = str_replace('(NIFTY 50)', '',$row[2]);
                            if (strpos($row[2], "NIFTY") !== FALSE) { // Yoshi version
                                        echo "<tr ><td style='color: rgb(132,194,37);'>". $row[1]."</td><td style='color: rgb(132,194,37);'>". $sector."</td><td style='color: rgb(132,194,37);'>". $row[11]."</td><td style='color: rgb(132,194,37);'>". $row[3]."</td><td style='color: rgb(132,194,37);'>".$row[4]."</td><td style='color: rgb(132,194,37);'>".$row[7]."</td><td style='color: rgb(132,194,37);'>".$row[8]."</td><td style='color: rgb(132,194,37);'>".$row[9]."</td><td style='color: rgb(132,194,37);'>".$row[10]."</td></tr>";
                        
                                    }
                             else
                             echo "<tr><td>". $row[1]."</td><td>". $sector."</td><td>". $row[11]."</td><td>". $row[3]."</td><td>".$row[4]."</td><td>".$row[7]."</td><td>".$row[8]."</td><td>".$row[9]."</td><td>".$row[10]."</td></tr>";
                        }
                    }
                  }
 // $Script=array("ADANIPORTS","AMBUJACEM","ASIANPAINT","BAJFINANCE");
  
  
*/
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
 }
      else{
        echo "<span class='col-lg-12 panel-heading'> Under Construction </span>";  
      }
?>
    </body>
</html>