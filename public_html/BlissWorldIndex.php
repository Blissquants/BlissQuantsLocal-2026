<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<?php
    include("header.php");
?>
<html>
    <head>      
       
          <link rel="stylesheet" href="css/jquery-ui.css">
        
        <script src="jquery-1.9.1.js"></script>
          <script src="js/BlissWorldIndex.js"></script>
            <script type="text/javascript" language="javascript" src="bootstrap-3.3.4-dist/js/jquery.carouFredSel-6.0.4-packed.js"></script>
         <script type="text/javascript" language="javascript" src="bootstrap-3.3.4-dist/js/news-ticker.js"></script>
         
         <style>
      

table.scroll tbody {
    max-height: 370px;
    width: 320px;
    display: block;
    zoom: 1;

    *display: inline;
    overflow-y: 370px;
    overflow-x: auto;
    // position: absolute;
}
@media  (min-width: 400px) and (max-width: 2000px){
    table.scroll tbody {
    max-height:370px;
    width: auto;
    display: block;
    zoom: 1;

    *display: inline;
    overflow-y: 370px;
    overflow-x: auto;
}
}

 .table-striped>tbody>tr:first-child>td, 
.table-striped>tbody>tr:first-child>th {
   background-color: rgb(132,194,37);
   font-size: 16px;
   font-family:'Open Sans','Verdana';
   font-weight: normal ;
   color: black;
   text-align: center;
   white-space:nowrap; /*width according to table content*/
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
                    <div class=" bliss-data-menu">
                    <ul class="nav nav-pills nav-stacked">
                           <li ><a href="BlissEarnings.php">Companies' Result</a></li>
                            <!-- <li><a href="BlissEconomic.php"> BlissData-Economic</a></li>
                            <li><a href="BlissSpread.php"> Implied VolatilitySpread</a></li>-->
<!--                            <li><a href="BlissVol.php"> Implied Volatility</a></li> -->
                            <li><a href="BlissEventCalendar.php"> Financial Calendar</a></li>                        
                            <li ><a href="BlissIndiaVix.php" > VIX</a></li> 
                              
                            <li><a href="BlissWorldIndex.php" class="active">  World Indices</a></li>
<!--                            <li><a href="BlissVolAll.php">IV Spread</a></li>-->
                               <li><a href="Bliss_Fii_Dii_Data.php">FII / DII Activities</a></li>
                               <li><a href="Bliss_upload_data_login.php" >Upload Data</a></li>
                    </ul> 
                        </div>
                 </div>
                
        <div class="col-lg-8 col-md-8 col-sm-8">   
                <div class="row title_all text-center" style="padding-left: 70px" >
                        World Indices
                       <span  class="small_font pull-right" >Live Market</span>
                    </div>
               <div class="btn-group" id="filterDay" data-toggle="buttons">
                   
                    <label class="btn btn-default active">
                        <input type="radio" id="asia" name="quality" value="1" /> Asia
                    </label> 
                    
                    <label class="btn btn-default">
                        <input type="radio" id="europe" name="quality" value="3" /> Europe
                    </label> 
                   <label class="btn btn-default">
                        <input type="radio" id="us" name="quality" value="2" /> US
                    </label> 
                    <label class="btn btn-default ">
                        <input type="radio" id="all" name="quality" value="0" /> All
                    </label> 

                </div>
                    <table  class="table table-striped table-condensed text-center scroll" id="wi_dyn_table2" >
                         <tbody>
                               <tr>
                                    <th>Country</th>
                                    <th>Index</th>
                                    <th>Time(IST)</th>
                                    <th>Last Trade</th>
                                    <th>Change</th>
                                    <th>1 Day perf.</th>
                               </tr>
                               <span class="footer">* Data may be delayed by 5 to 10 minutes.   * Off-market hours are shown by grey colored font.</span>
                         </tbody>
                     </table>  
            
                 </div>
                <!--Coded By Aakash Gandhi -->
           <div id="wrapper1" class="footer1 panel-body">
			
			<?php
                        include 'news_ticker_footer.php';
                        ?>
	</div>
                  </div>
                  <?php
    
    include("html/footer.html");
?>
            
      
   
</body>
  
</html>
