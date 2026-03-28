<!doctype html>         
<?php
/*$time;
$time = microtime();
$time = explode(' ', $time);
$time = $time[1] + $time[0];
$start = $time;*/

//    include("session_check.php");      
    include("header.php"); 
   // include("html/BlissVol.html");   
   
 /*   
 $time = microtime();
$time = explode(' ', $time);
$time = $time[1] + $time[0];
$finish = $time;
$total_time = round(($finish - $start), 4);
echo 'Page generated in '.$total_time.' seconds.----------';*/
?>
 <html>
  <head>
    <title>Bliss Vol</title>  
   
    <link href="css/BlissVol.css" rel="stylesheet">    
    <script src="js/jquery-ui.js"></script>    
      <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
               
		<script type="text/javascript" language="javascript" src="js/jquery.js"></script>
                   <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>
     <script type="text/javascript" src="amstockchart/amcharts/amcharts.js"></script>
    <script type="text/javascript" src="amstockchart/amcharts/serial.js"></script>    
        <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">    
    <script src="js/dateformat.js"></script>
    <script src="js/BlissVol.js"></script>
   
  </head>
  <body onload="range_sel('1day');range_heatmap('1day')">    
            <div id="chartdiv_vol"></div>
          
              
    <div class="row wrap">
         <div class="col-lg-2">
                    <ul class="nav nav-stacked nav-pills">
                       <li ><a href="BlissEarnings.php">Companies' Result</a></li>
                      <!--   <li><a href="BlissEconomic.php"> BlissData-Economic</a></li>
                       <li><a href="BlissSpread.php"> Implied VolatilitySpread</a></li> -->
                        <li><a href="BlissVol.php"  class="active"> Implied Volatility</a></li>
                        <li><a href="BlissEventCalendar.php"> Financial Calendar</a></li>
                       <li><a href="BlissIndiaVix.php"> VIX</a></li>
                        <li><a href="BlissWorldIndex.php">  World Indices</a></li>
                        <li><a href="BlissVolAll.php">IV Spread</a></li>
                       
                    </ul>     
                 </div>
        <div class="col-md-8">
            <div class="row title_all text-center" style="padding-left:170px;">
               Bliss Impliedvolatility
               <span  class="blink small_font pull-right" id="vol_time"></span>
            </div>
           </div>
                <div class="col-lg-5">   
                   
                     <form class="form-inline" role="form"> 
                          <div class="input-group">
                    <!-- USE TWITTER TYPEAHEAD JSON WITH API TO SEARCH -->
                    <input class="form-control control_color_1" id="search1" name="search" placeholder="Search for" onKeyUp ="range_sel(document.getElementById('search1').value)" required>
                   <!-- <span class="input-group-btn ">
                        <button  class="btn btn-default control_color_1"><i class="glyphicon glyphicon-search"></i></button>
                    </span>-->
                         </div>
                         <span class="BlissFontColor">
                             View</span> <select name="range" onchange="range_sel(this.value)" class="form-control control_color_1" id="range">                    
                            <option value="" ></option>
                            <option value="1day" selected="selected">1 day</option>
                            <option value="week" >1 Week</option>
                            <option value="fifteen">15 Days</option>
                            <option value="one_m" >1 Month</option>
                            <option value="three_m">3 Month</option>
                            <option value="all">All time</option>
                             </select><span class="BlissFontColor">Records</span>
                     </form>
                    <div >
            
			<table id="vol-table"  cellpadding="0" cellspacing="0" border="0" class=" table table-striped text-center" width="100%">
					<thead>
						<tr>
							<th>Company name</th>
							<th>Min-Max IV(%)</th>
							<th>Current IV(%)</th>
							<th>Graph</th>
						</tr>
					</thead>
			</table>
		</div>
                      </div>
        <div class="col-lg-5 text-center">  
          
             <form class="form-inline" role="form">   
                    <select name="range" onchange="range_heatmap(this.value)" class="form-control control_color_1" id="range2">                    
                        <option value="" ></option>
                        <option value="1day" selected="selected">1 day</option>
                        <option value="week" >1 Week</option>
                        <option value="fifteen" >15 Days</option>
                        <option value="one_m">1 Month</option>
                        <option value="three_m">3 Month</option>
                        <option value="all">All time</option>
                    </select>
             </form>
           
            <table id="dyn_t2" class="text-center BlissVolHeatmap BlissColor">
            <thead>
                <tr>                
                    <td colspan="4" class="BlissColor"></td>
                </tr>  
            </thead>
            
             </table> 
            <br>
            
        </div>
    
    </div>
            

    </body>
</html>
         
   <?php
    include("html/footer.html");    
    ?>