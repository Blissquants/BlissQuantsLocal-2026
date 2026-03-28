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
       <script src="js/BlissWiHeatmap.js"></script>
        <!-- <script>
            function updateQuotes(data) {
             for (ticker in quote) {
              var symbol = quote[ticker];
              document.write('<div>Price of ' + ticker + ' is ' + symbol['Last'] + '</div>');
             }
            }
        </script> 
 <script src="http://feeds.financialcontent.com/*****/JSQuote?Ticker=YHOO+AAPL+MSFT"></script>-->
    </head>
    <body>  
            <div class="row wrap">
                <div class="col-lg-2">
                    <ul class="nav nav-pills nav-stacked">
                         <li ><a href="BlissEarnings.php">Companies' Result</a></li>
                         <!-- <li><a href="BlissEconomic.php"> BlissData-Economic</a></li>
                      <li><a href="BlissSpread.php"> Implied VolatilitySpread</a></li> -->
                        <li><a href="BlissVol.php"> Implied Volatility</a></li>
                        <li><a href="BlissEventCalendar.php"> Financial Calendar</a></li>
                       <li><a href="BlissIndiaVix.php"> India Vix v/s Nifty</a></li>
                         <li ><a href="BlissWorldIndex.php" class="active">  World Indices</a></li>
                        
                    </ul>     
                 </div>
                 <div class="col-md-8">
                   <div class="row title_all text-center" style="padding-left: 70px" >
                        World Indices
                       <span  class="small_font pull-right" >Live Market</span>
                    </div>
           </div>
           <div class="col-lg-8">           
                <div id="area">
                    <table id="wi_dyn_table" class="text-center" style="color: black;">
                         <thead>
                               
                         </thead>
                     </table>  
                 </div>
            </div>
         
    </div>      
</body>
    </body>
</html>
<?php
    
    include("html/footer.html");
?>