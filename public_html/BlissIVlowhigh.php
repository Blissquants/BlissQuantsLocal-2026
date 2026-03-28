<!doctype html>
<?php
include("header.php");
?>
 <html>
  <head>
    <title> BlissQuants - Delta Hedging | Fund Management </title>
    <link href="css/BlissVol.css" rel="stylesheet">    
    <script src="js/jquery-ui.js"></script>    
      <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
               
		<script type="text/javascript" language="javascript" src="js/jquery.js"></script>
                   <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>
     <script type="text/javascript" src="amstockchart/amcharts/amcharts.js"></script>
    <script type="text/javascript" src="amstockchart/amcharts/serial.js"></script>    
        <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">    
    <script src="js/dateformat.js"></script>
    <script src="js/BlissIVlowhigh.js"></script>     
    
     <style>
         .tab-pane{
             background-color: transparent !important;             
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
 .table{
             text-align: left;
            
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
        <li> <a href="BlissIVHighLow.php" > High Vol </a></li>
         <li class="active"> <a href="BlissIVlowhigh.php" > Low Vol </a></li>    
         <li> <a href="Intraday_IV.php" > Intraday ATM </a></li>
        
          <li  > <a href="IV.php" > BlissVOL </a></li>
           <li> <a href="BlissDelta_Data.php" > Delta Dashboard </a></li>
            <li > <a href="IV_filter.php" > F1L </a></li>
            <li  > <a href="f2_iv.php" > F2H </a></li>
            <li  > <a href="F3R.php" > F3R </a></li>
                     <li > <a href="F3R_feb.php" > F3R Feb </a></li>
            <li  > <a href="F4E.php" > F4E </a></li>
             <li  > <a href="NiftyBN_strikes.php" > NBN </a></li>
           <li><form class="form-inline" role="form"> 
                          <div class="input-group">
                    <!-- USE TWITTER TYPEAHEAD JSON WITH API TO SEARCH -->
                    <input class="form-control control_color_1" id="search1" name="search" placeholder="Search for" onKeyUp ="range_sel('search')" required>
                   <!-- <span class="input-group-btn ">
                        <button  class="btn btn-default control_color_1"><i class="glyphicon glyphicon-search"></i></button>
                    </span>-->
                         </div>
                         <span class="BlissFontColor">
                             View</span> <select name="range" onchange="range_sel(this.value)" class="form-control control_color_1" id="range">                    
                            <option value="" ></option>
                            <option value="1day" >1 day</option>
                            <option value="week" selected="selected">1 Week</option>
                        
                            <option value="one_m" >1 Month</option>
                            
                             </select><span class="BlissFontColor">Records</span>
                     </form> </li>
    </ul>
               

    
      
        
                 
                    <div >
                        <table id="vol-table-low"  class=" table table-striped table-bordered" >
					<thead>
						<tr>
                                                    <th class="col-lg-2">Company name</th>
                                                    <th class="col-lg-2">CMP</th>
                                                    <th class="col-lg-2">High IV</th>
                                                    <th class="col-lg-2">Low IV</th>
                                                    <th class="col-lg-2">Current IV(%)</th>
                                                    <th class="col-lg-2">Chart</th>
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



