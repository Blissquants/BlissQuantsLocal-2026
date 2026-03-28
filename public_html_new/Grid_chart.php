<!doctype html>
<?php
include("header.php");
include("./db_connect.php");
error_reporting(0);
?>
 <html>
  <head>
    <title> BlissQuants - Delta Hedging | Fund Management </title>
       <meta http-equiv="refresh" content="300">
    <script src="js/jquery-ui.js"></script>    
      <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
               
		<script type="text/javascript" language="javascript" src="js/jquery.js"></script>
                   <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>
      <script type="text/javascript" src="amstockchart/amcharts/amcharts.js"></script>
    <script type="text/javascript" src="amstockchart/amcharts/serial.js"></script>    
     <script type="text/javascript" src="amstockchart/amcharts/light.js"></script>    
        <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">    
    <script src="js/dateformat.js"></script>
    <script src="js/chart_vol.js"></script>     
   

<script src="https://www.amcharts.com/lib/3/plugins/export/export.min.js"></script>
<link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
<script src="https://www.amcharts.com/lib/3/themes/light.js"></script>
   
     <style>
         span:hover{
             background-color: blue;
         }
            #chartdiv_vol,#chartdiv_vol1,#chartdiv_vol2,#chartdiv_vol3 {/*,#chartdiv_vol3,#chartdiv_vol4,#chartdiv_vol5,#chartdiv_vol6,#chartdiv_vol7,#chartdiv_vol8*/
	width		: 30%;
       position        :fixed;
      
	height		: 27%;
      border          : 0px solid;
        border-color    : white;
       
	font-size	: 11px;
        background-color: transparent;  
      
       
        }
        #chartdiv_vol3,#chartdiv_vol4,#chartdiv_vol5 {/*,#chartdiv_vol3,#chartdiv_vol4,#chartdiv_vol5,#chartdiv_vol6,#chartdiv_vol7,#chartdiv_vol8*/
	width		: 30%;
       position        :fixed;
      top:33%;
	height		: 27%;
      border          : 0px solid;
        border-color    : white;
       
	font-size	: 11px;
        background-color: transparent;  
      
       
        }
         #chartdiv_vol6,#chartdiv_vol7,#chartdiv_vol8{/*,#chartdiv_vol3,#chartdiv_vol4,#chartdiv_vol5,#chartdiv_vol6,#chartdiv_vol7,#chartdiv_vol8*/
	width		: 30%;
       position        :fixed;
      top:66%;
	height		: 27%;
      border          : 0px solid;
        border-color    : white;
       
	font-size	: 11px;
        background-color: transparent;  
      
       
        }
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
.table-striped>thead>tr:first-child>td, 
.table-striped>thead>tr:first-child>th {
   background-color: rgb(132,194,37);
   font-size: 14px;
   color: blue;
   text-align: center;
   padding: 2px;
   white-space:nowrap;/*width according to table content*/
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
    <body  onload="showdata_daily_vol('ADANIPOWER','chartdiv_vol');showdata_daily_vol('M&MFIN','chartdiv_vol1');showdata_daily_vol('BIOCON','chartdiv_vol2');showdata_daily_vol('VOLTAS','chartdiv_vol3');showdata_daily_vol('IBULHSGFIN','chartdiv_vol4');showdata_daily_vol('TATASTEEL','chartdiv_vol5');showdata_daily_vol('LT','chartdiv_vol6');showdata_daily_vol('AMBUJACEM','chartdiv_vol7');showdata_daily_vol('TATAELXSI','chartdiv_vol8');">   <!-- by default load 1 day data showdata_daily_vol('RELIANCE','chartdiv_vol3') -->  
          <div id="get_name"></div>
       
         
         <div class="row">
            <div class="col-xs-4 col-md-4 col-lg-4"> <div id="chartdiv_vol"></div></div>
            <div class="col-xs-4 col-md-4 col-lg-4"><div id="chartdiv_vol1"></div></div>
            <div class="col-xs-4 col-md-4 col-lg-4"><div id="chartdiv_vol2"></div></div>
         </div> 
          <div class="row">
            <div class="col-xs-4 col-md-4 col-lg-4"> <div id="chartdiv_vol3"></div></div>
            <div class="col-xs-4 col-md-4 col-lg-4"><div id="chartdiv_vol4"></div></div>
            <div class="col-xs-4 col-md-4 col-lg-4"><div id="chartdiv_vol5"></div></div>
         </div>
        <div class="row">
            <div class="col-xs-4 col-md-4 col-lg-4"> <div id="chartdiv_vol6"></div>   </div>
            <div class="col-xs-4 col-md-4 col-lg-4"><div id="chartdiv_vol7"></div></div>
            <div class="col-xs-4 col-md-4 col-lg-4"><div id="chartdiv_vol8"></div></div>
       </div>

    <div class="row wrap"> </div>
     
         
       <?php
include("html/footer.html");    
 
?>
</html>