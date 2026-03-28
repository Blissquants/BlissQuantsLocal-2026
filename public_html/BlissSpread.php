<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<?php
    include("./header.php");
    include("html/footer.html");
?>     
<html>
  <head>
    <script src="dateformat.js"></script>
    <script src="BlissSpread.js"></script>   
  </head>
  <body>      
      <div class="row ">
                <div class="col-lg-2">
                    <ul class="nav nav-pills nav-stacked">
                          <li ><a href="BlissEarnings.php">Companies Result</a></li>
                        <!--   <li><a href="BlissEconomic.php"> BlissData-Economic</a></li>
                     <li ><a href="BlissSpread.php" class="active"> Implied VolatilitySpread</a></li>-->
                        <li><a href="BlissVol.php"> Implied Volatility</a></li>
                        <li><a href="BlissEventCalendar.php"> Financial Calendar</a></li>
                        <li><a href="BlissCalc.php"> BlissCalc</a></li>
                        <li><a href="BlissWorldIndex.php">  World Indices</a></li>
                        <li><a href="BlissIndiaVix.php"> India Vix v/s Nifty</a></li>
                        
                     </ul>     
                </div>
           <div class="col-lg-8 text-center" id="spread"> 
               <form class="form-inline" role="form">   
                <select name="range_spread" class="form-control" onchange="range_spread(this.value)" id="range_spread">                    
                    <option value="" ></option>
                    <option value="week" >1 Week</option>
                    <option value="fifteen" selected="selected">15 Days</option>
                    <option value="one_m">1 Month</option>
                    <option value="three_m">3 Month</option>
                    <option value="all">All time</option>
                </select>
               </form>
                 <table class="table table-striped table-condensed" id="dyn_t_spread">
                    <thead>
                        <tr>                
                            <td>Spread Name</td>
                            <td >Max Spread(%)</td>
                            <td>Min Spread(%)</td>
                            <td >Current Spread(%)</td>                    
                        </tr>      
                    </thead>
                </table>     
            </div>  
          <div class="col-lg-2"><div id="spread_update" class="blink WhiteColor small_font col-sm-12 text-center pull-right"></div></div>
        </div>
     
  </body>
</html>
