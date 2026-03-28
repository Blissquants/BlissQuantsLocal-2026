<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
 <?php
        include './header.php';
        error_reporting(0);
ini_set('display_errors', 0);
      ?> 
<html>
      <head>
        <title>Bliss Earnings</title>   
         <script src="js/jquery-ui.js"></script>
             <link rel="stylesheet" href="css/jquery-ui.css">
       <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
     <script type="text/javascript" language="javascript" src="bootstrap-3.3.4-dist/js/jquery.carouFredSel-6.0.4-packed.js"></script>
         <script type="text/javascript" language="javascript" src="bootstrap-3.3.4-dist/js/news-ticker.js"></script>
       	<script type="text/javascript" language="javascript" src="js/jquery.js"></script>
		  <script src="js/dateformat.js"></script>   
		  <script language="JavaScript" src="js/BlissEarnings.js" type="text/javascript"></script>
                  <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>
                <script type="text/javascript" src="amstockchart/amcharts/amcharts.js"></script>
           <script type="text/javascript" src="amstockchart/amcharts/serial.js"></script>
           <script type="text/javascript" src="amstockchart/amcharts/themes/light.js"></script>
            <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css" />
        <style>
     #chartdiv {
	width		: 55%;
        position        :fixed;
        z-index         : 10; 
	height		: 60%;
        left            : 20%;
        top             : 20%;
        border          : 5px solid;
        border-color    : white;
	font-size	: 11px;
        background-color: rgb(58, 53, 49);  
        display: none;
        }
        
</style>       
    </head>
     <body>         
            <div class="row wrap">
                <div class="col-lg-2 col-md-2 col-sm-2">
                
                   <div class="navbar-header">
                        <button type="button" class="navbar-toggle  btn-lg" data-toggle="collapse" data-target=".bliss-data-menu">
                            <span class="title_all">Data-Menu</span><span class="glyphicon glyphicon-th"></span>
                        </button>
                    </div> 
                    <div class="navbar-collapse collapse bliss-data-menu">
                    <ul class="nav nav-stacked nav-pills">
                        <li ><a href="BlissEarnings.php" class="active">Companies' Result</a></li>
                        <!--   <li><a href="BlissEconomic.php"> BlissData-Economic</a></li>                        
                        <li><a href="BlissSpread.php"> Implied VolatilitySpread</a></li>
                        <li><a href="BlissVol.php"> Implied Volatility</a></li>-->
                        <li><a href="BlissEventCalendar.php"> Financial Calendar</a></li>
                        <li><a href="BlissIndiaVix.php">VIX</a></li>
                        <li><a href="BlissWorldIndex.php">  World Indices</a></li>      
                        <li><a href="Bliss_Fii_Dii_Data.php">FII / DII Activities</a></li>
                        <li><a href="Bliss_upload_data_login.php" >Upload Data</a></li>
                    </ul>  
                        </div>
                 </div>
                
           <div class="col-lg-9 col-md-9 col-sm-9 text-center">   
               <div class="row title_all text-center">
              Analysis of companies’ result impact on stock price
              
          <?php    $file_path2 = "//192.168.119.24/tempBliss_192.168.105.174_spider/blisstrend/".$files1[0];
              if (file_exists($file_path2)) {
                  date_default_timezone_set('Asia/Kolkata');?>
              <span  class="small_font pull-right" ><?php echo "Last updated : " . date ("d M Y|h:iA", filemtime($file_path2)); } ?></span>
            </div>
               <form class="form-inline text-center" role="form">  
               
                    <!-- USE TWITTER TYPEAHEAD JSON WITH API TO SEARCH -->
                            <input id="search1" name="search" class="form-control control_color_1"  placeholder="Search for" >
                    
                        <div class="input-group input-group-lg control_color_1">      
                     <div class="input-group-btn " id="b1">                       
                         <input type='button' class="form-control control_color_1" name='b1' onclick="range_sel(this.value)" value="<<" >                        
                     </div>                
                     <div class="input-group-btn " id="range_text">                       
                         <input type='text' size="15" name='day' id='day1' class="form-control control_color_1" placeholder="From"  > -                 
                     </div>   
                     <div class="input-group-btn ">                       
                              <input type='text' size="15"class="form-control control_color_1"  name='day' id='day2' placeholder="To"  >                        
                     </div>     
                     <div class="input-group-btn" id="b2">                       
                         <input type='button' class="form-control control_color_1" name='b2' onclick="range_sel(this.value)" value=">>">                        
                     </div>
                     <div class="input-group-btn" id="b3">                       
                         <input type='button' class="form-control control_color_1" name='b3' onclick="range_sel(this.value)" value="Go">                        
                     </div>
                     <div class="input-group-btn"  width="100%"> 
                         <select name="range" onchange="range_sel(this.value)" class="form-control control_color_1" id="range">                    
                             <option value=""></option>
                             <option value="today" >Today</option>
                             <option value="week" selected="selected">Week</option>
                             <option value="month"> Month</option>
                              <option value="range">Range</option>
                         </select>
                     </div>
                            </div>
             </form>
	<div >
            
			<table id="employee-grid"  cellpadding="0" cellspacing="0" border="0" class=" table table-striped text-center" width="100%">
					<thead>
						<tr>
							<th>Company name</th>
							<th>Date</th>
							<th>Time(IST)</th>
							<th>Change(%)</th>
                                                        <th>Movement (Min - Max(%))<br>Result day changes</th>
                            <th>Chart</th>
						</tr>
					</thead>
			</table>
		</div>
	
	      <div id="chartdiv" ></div>	
		 
            
           </div>
                
              <div id="wrapper1" class="footer1 panel-body">
			
			<?php
                              include 'news_ticker_footer.php';
                        ?>
		</div>
 </div>   
                 <?php
 include ("./html/footer.html");
        ?>
               
                 
            
         
      
</body>
</html>



