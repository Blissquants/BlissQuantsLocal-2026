
<?php
include("header.php");
include 'newsticker_read.php';
date_default_timezone_set('Asia/Kolkata');
 $day=date('D');
  $current_date = date('H:i');
//echo $current_date;
?> 
<html>
    
    <head>
        <script src="js/jquery-ui.js"></script>
        <script type="text/javascript" src="amstockchart/amcharts/amcharts.js"></script>
        <script type="text/javascript" src="amstockchart/amcharts/serial.js"></script>        
        <script src="js/dateformat.js"></script>
        <link rel="stylesheet" href="css/jquery-ui.css" /><!-- for datepicker UI--->       
            
       
         <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css" />
         <link href="css/BlissIndiaVix.css" rel="stylesheet">
        <script src="js/BlissIndiaVix2.js"></script>
         <style>
             .nav-tabs{    
    margin-left: 0%;   
    border: none;
    height: 38px;
   
    }
   .nav-tabs > li > a{      
     width: 100%;
    background-color: #474545;
    margin-bottom: 3px;
    border-radius: 0;
    color: white;
    font-size: 14px;
    text-align: center;
    border: none; 
    height: 38px;
    }
    li > a.active{
        background-color: rgb(132,194,37);
        height: 38px;
    }
         </style>
    
    </head>
    <body >      
                  
          <div class="row wrap">
             
                <div class="col-lg-2 col-md-2 col-sm-2">
                     <div class="navbar-header">
                        <button type="button" class="navbar-toggle  btn-lg" data-toggle="collapse" data-target=".bliss-data-menu">
                           
                           
                             <span class="title_all">Data-Menu</span><span class="glyphicon glyphicon-th"></span>
                                   
                        </button>
                        </div> 
                    <div class="bliss-data-menu">
                        <ul class="nav nav-pills nav-stacked">
                            <li ><a href="BlissEarnings.php">Companies' Result</a></li>
                            <!-- <li><a href="BlissEconomic.php"> BlissData-Economic</a></li>
                            <li><a href="BlissSpread.php"> Implied VolatilitySpread</a></li>-->
<!--                            <li><a href="BlissVol.php"> Implied Volatility</a></li> -->
                            <li><a href="BlissEventCalendar.php"> Financial Calendar</a></li>                        
                            <li ><a href="BlissIndiaVix.php" class="active"> VIX</a></li> 
                              
                            <li><a href="BlissWorldIndex.php">  World Indices</a></li>
<!--                            <li><a href="BlissVolAll.php">IV Spread</a></li>-->
                               <li><a href="Bliss_Fii_Dii_Data.php">FII / DII Activities</a></li>
                               <li><a href="Bliss_upload_data_login.php" >Upload Data</a></li>
                        </ul>     
                    </div>
                </div>
              
      <div class="col-lg-8 col-md-8 col-sm-8 ">    
                  <div class="row title_all text-center" >
               VIX -  Volatility Index 
               <span  class="small_font pull-right" id="vix_update"></span>
            </div>
           <form class="form-inline text-center" role="form"> 
                   <!--Coded By Aakash Gandhi -->
                 <div class=" bliss-data-menu text-right">
                   <ul class="nav nav-tabs" role="tablist">
                       <li class="active"><a href="BlissIndiaVix.php"  role="tab" data-toggle="tab">IndiaVIX v/s Nifty</a></li>
                       <li class="inactive"><a href="cboe_vix.php">IndiaVIX v/s CBOE VIX(USA)</a></li>
                       
                       <li >	
                           <div class="input-group input-group-lg  control_color_1" >
                <div class="input-group-btn" id="b1_vq">                       
                    <input type='button' class="form-control control_color_1" name='b1'  onclick="range_sel_vq(this.value)" value="<<" >                        
                </div> 
                <div class="input-group-btn" id="range_text_vq">                       
                    <input type='text' class="form-control control_color_1" size="10"   name='range1' id='day1_vq' placeholder="From"  >  -                      
                </div>              
                <div class="input-group-btn">                      
                    <input type='text' class="form-control control_color_1" size="10"  name='range2' id='day2_vq' placeholder="To" >                        
                </div>  
                <div class="input-group-btn" id="b2_vq">                       
                    <input type='button' class="form-control control_color_1" name='b2' onclick="range_sel_vq(this.value)" value=">>">                        
                </div>
                <div class="input-group-btn" id="b3_vq">                       
                    <input type='button' class="form-control control_color_1" name='b3'  onclick="range_sel_vq(this.value)" value="Go">                        
                </div>
                <div class="input-group-btn"> 
                    <select name="range_vq" class="form-control control_color_1"  onchange="range_sel_vq(this.value)"  id="range_vq">  
                       <option value="week" >Week</option>
                       <option value="month" > Month</option>
                       <option value="year" selected="selected">Year</option>
                       <option value="range">Range</option>
                    </select>
                </div>
                  </div> 
                       </li>
                   </ul>      
                    
               </div>
                   <!--End -->
           </form>
                <div id="chartdiv2" ></div> 
        
            
            </div>
               <div class="col-lg-2 col-md-2 col-sm-2">
                   <!--Coded By Aakash Gandhi -->
                <div class="ticker nav-pills">
                     <h3>Market Today<br><span class="h3"><?php echo $datetime; ?></span></h3>
                     <ul id="ticker">
                     
                       
                      <!--   <li><span class="span">Sensex:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($sensex_change<0)echo "color:#ff0000"?><?php if($sensex_change >0)echo "color:#07DA0F"?>"><?php echo $sensex."&nbsp;&nbsp;(".$sensex_change; ?></span>
                        <br><br><span class="span">Nifty:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($nifty_change<0)echo "color:#ff0000"?><?php if($nifty_change >0)echo "color:#07DA0F"?>"><?php echo $nifty1."&nbsp;&nbsp;(".$nifty_change; ?></span>
                        <br><br><span class="span">BankNifty:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($banknifty_change<0)echo "color:#ff0000"?><?php if($banknifty_change >0)echo "color:#07DA0F"?>"><?php echo $banknifty."&nbsp;(".$banknifty_change; ?></span>
                        <br><br><span class="span">India VIX:</span><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?><?php if($indiavix_change<0)echo "color:#ff0000"?><?php if($indiavix_change >0)echo "color:#07DA0F"?>"><?php echo $indiavix."&nbsp;&nbsp;(".$indiavix_change; ?></span></li>
                   -->      <li><span class="span">Gainers (≥+5%):-</span><br> <span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?>color:#07DA0F"><?php echo $uppercircuit; ?></span></li>
                         <li><span class="span">Losers (≤-5%):-</span><br> <span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?>color:#ff0000"><?php echo $lowercircuit; ?></span></li>
                          <li><span class="span">52 week High:</span><br><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?>color:#07DA0F"><?php echo $wkhigh1; ?></span></li>
                          <li><span class="span">52 week low:</span><br><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?>color:#ff0000"><?php echo $wklow1;?></span></li>
                        <li><span class="span">Life time high:</span><br><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?>color:#07DA0F"><?php echo $lifetimehigh; ?></span></li>
                        <li><span class="span">Life time low:</span><br><span style="<?php if($current_date < '09:15' || $current_date > '15:30' || $day == 'Sat' || $day == 'Sun')echo "color:grey"?>color:#ff0000"><?php echo $lifetimelow; ?></span></li>
                        <li><span class="span">Security in ban period:</span><br><?php echo $securityban; ?></li>
                        <li><span class="span">Company result:</span><br><?php echo $company; ?></li>
                        <li><span class="span">Economic event:</span><br><?php echo $event; ?></li>
                       
                    </ul>
                </div>
            </div>
      
            
                             </div>    
     
             <?php
include("html/footer.html");
?>
               
      
          
           <!--End -->
    </body>
</html>
