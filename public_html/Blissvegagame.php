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
     
        <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">    
    <script src="js/dateformat.js"></script>
    <script src="js/Blissvega_game.js"></script>   
    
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
           
      </div>
            
               
<div class="col-lg-9 col-md-9 col-sm-9 text-center "> 
    
             <span  class="small_font pull-right" id="last_update" style="color:white"></span>
                
             <ul class="nav nav-tabs">
                  <li> <a href="Blisstheta_game.php" > Theta Game </a></li>
                  <li class="active" > <a href="Blissvegagame.php" > Vega Game </a></li>
            </ul>
                     <div >
            
			<table id="vol-table" class=" table table-striped text-center table-bordered" >
					<thead>
						<tr>
							<th class="col-lg-2">Company name</th>
                                                        <th class="col-lg-2">CMP</th>
                                                        <th class="col-lg-2">Date</th>
							<th class="col-lg-2">Prev IV</th>
							<th class="col-lg-2">Current IV(%)</th>
							<th class="col-lg-2">Change</th>
                                                        <th class="col-lg-2">Avg Vega vol</th>
							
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



