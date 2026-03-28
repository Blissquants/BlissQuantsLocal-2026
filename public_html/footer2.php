
<?php
//include("header.php");
?>

<html>
  <head>
    <title>Bliss Vol</title>  
   
    <link href="css/BlissVol.css" rel="stylesheet">    
    <script src="js/jquery-ui.js"></script>    
     <script type="text/javascript" src="amstockchart/amcharts/amcharts.js"></script>
    <script type="text/javascript" src="amstockchart/amcharts/serial.js"></script>       
    <script src="js/dateformat.js"></script>
    <script src="js/BlissVol.js"></script>
    <script src="js/BlissWiHeatmap.js"></script>
    <script>
    var wi_data_interval;
    $(function() {
        range_heatmap_w();
     wi_data_interval =   setInterval(function() 
        {
           range_heatmap_w();
        }, 2000);
   $('#wi').bind('click', function (e) {
        wi_data_interval =   setInterval(function() 
        {
           range_heatmap_w();
        }, 2000);
    });
    $('#vol').bind('click', function (e) {
       clearInterval(wi_data_interval);
    });
});
    </script>
  </head>
  <body onload="range_heatmap('one_m')">    
            <div id="chartdiv_vol"></div>
          
              
    <div class="row wrap">
         <div class="col-lg-2">
                    <ul class="nav nav-stacked nav-pills">
                       <li ><a href="BlissEarnings.php">Companies' Result</a></li>
                      <!--   <li><a href="BlissEconomic.php"> BlissData-Economic</a></li>
                       <li><a href="BlissSpread.php"> Implied VolatilitySpread</a></li> -->
                        <li><a href="BlissVol.php"  class="active"> Implied Volatility</a></li>
                        <li><a href="BlissEventCalendar.php"> Financial Calendar</a></li>
                       <li><a href="BlissIndiaVix.php"> India Vix v/s Nifty</a></li>
                        <li><a href="BlissWorldIndex.php">  World Indices</a></li>
                       
                    </ul>     
                 </div>
        <div class="col-md-8">
            <div class="row title_all text-center" style="padding-left:170px;">
               Analysis of At-the-money option Implied volatility
               <span  class="small_font pull-right" id="vol_time"></span>
            </div>
           </div>
                
        <div class="col-lg-9 text-center"> 
            
            <div class="tabbable-panel">
				<div class="tabbable-line">
					<ul class="nav nav-tabs ">
						<li  id="wi">
							<a href="#tab_default_1" data-toggle="tab">
							World Indices </a>
						</li>
						<li id="vol">
							<a href="#tab_default_2" data-toggle="tab">
							Volatility </a>
						</li>
						
					</ul>
					<div class="tab-content">
						<div class="tab-pane active" id="tab_default_1">
							<div id="area">
                    <table id="wi_dyn_table" class="text-center" style="color: black;">
                         <thead>
                               
                         </thead>
                     </table>  
                 </div>
						</div>
						<div class="tab-pane" id="tab_default_2">
							<form class="form-inline" role="form">   
                    <select name="range" onchange="range_heatmap(this.value)" class="form-control control_color_1" id="range2">                    
                        <option value="" ></option>
                        <option value="week" >1 Week</option>
                        <option value="fifteen" >15 Days</option>
                        <option value="one_m" selected="selected">1 Month</option>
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
                </div>

        </div>
    </div>
</div>

			
			
			
            
          
             
            <br>
            
            
        </div>
    
    </div>
    </body>
</html>
<?php
include("html/footer.html");
?>