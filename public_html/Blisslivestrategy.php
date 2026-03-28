<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
 <?php
  ob_start(); 
        include './header.php';
         require 'db_connect.php';
         
        
      ?> 
<html>
      <head>
        <title>Bliss Live Strategy</title>   
         <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
   <script type="text/javascript" language="javascript" src="js/jquery.js"></script>
   <script src="js/jquery-ui.js"></script>
    <script src="js/dateformat.js"></script>
    <script src="js/script.js"></script>
   
     
      <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>  
        
      <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">      
             <script  type="text/javascript" language="javascript">
                      $(document).on('keypress', 'input', function (e) {
    if (e.which == 13) {
        e.preventDefault();
        // Get all focusable elements on the page
        var $canfocus = $(':focusable');
        var index = $canfocus.index(document.activeElement) + 1;
        if (index >= $canfocus.length) index = 0;
        $canfocus.eq(index).focus();
    }
    });
 
         </script>
        <style>
    h3{
        margin-top: 0;
    }
    .form-horizontal{
       text-align: left;
    }
       

 .table>tbody>tr>th, .table>tbody>tr>td { 
      
        color: white;
        
        border:1px !important; 
        width:5%;
        font-size: 14px;
         padding-bottom: 0px;
     
          text-align: center;
    }
     @media (min-width: 800px) and (max-width: 1100px) { 
               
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
           <div class="bliss-data-menu">
             
                <ul class="nav nav-stacked nav-pills">                  
                    <li><a  href="BlissIVHighLow.php" >Implied Volatality</a></li> 
                    <li><a href="get_collar.php">Live Strategy</a></li>
                    <li><a  href="Bliss_Daily_Data_Display.php">Daily M2M</a></li>
                    <li><a href="Imbalance_vol_spread.php" class="active">Extra</a></li>
                </ul>  

           </div>
      </div>
                
           <div class="col-lg-9 col-md-9 col-sm-9 text-center"> 
               
               <div class="row  title_all text-center">Strategy Advisor</div>
               <ul class='nav nav-tabs'>
                <li ><a href='Imbalance_vol_spread.php'>Call Spread</a></li>
                <li ><a href='Imbalance_put_spread.php'>Put Spread </a></li>
                <li ><a href='BlissIVSpread.php'>Spread</a></li>
                 <li class='active'><a href='Blisslivestrategy.php' >Strategy Advisor</a></li>
                  <li ><a href='trend_news.php'>BlissTrends</a></a></li>
                                
                  
            </ul>
               <div class="col-lg-5"></div>
               <div class="col-lg-2 title_all text-center">Live Strategy</div>
               <div class="row">
                     <form class="form-horizontal" action="" method="post" >
                   <table id="spreadsheet" cellpadding="0" cellspacing="0" border="0" class="table table-striped " >
                           <thead>
                                   <tr>
                                       <th>Scrip</th>
                                       <th>Option Position</th>
                                       <th>Entry Date</th>
                                       <th>Exit</th>
                                       <th>Performance</th>
                                       <th>Comment</th>                                       
                               </tr>
                       </thead>
                       <tbody >
                               <tr>
                                       <td>IOC</td>
                                       <td>
                                           390  CE  -4500  @3.1 <br> 
                                           370  PE   +1500  @5.25<br>
FO   +1500 @ 375.1</td>
                                       <td>19 JUL 2017</td>
                                       <td> Below 365 close</td>
                                       <td>
                                           Max Profit : 28500 <br>
                                           Max Loss (Below) : 1400
                                       </td>
                                       <td>  Gamma : 70 (With 1 Future) <br>
                                           Above Delta(Clear) : 382 <br>
                                           Average Vol : 27 / Current Vol : 37.7 <br>
                                           Margin with 1 Future : < 3Lac <br>
                                           Trend : Down <br>
                                           Max Pain Closing : 390 <br>
                                           Beta Value : 0.88 <br>
                                       </td>                                       
                               </tr>  
                       </tbody>
                   </table>
                     </form>
               </div>
               <div class="col-lg-5"></div>
               <div class="col-lg-2 title_all text-center">
          Historical Strategy
               <span  class="small_font pull-right" id="earning_update"></span>
            </div>

               
               <div class="row">
                     <form class="form-horizontal" action="" method="post" >
                   <table id="spreadsheet" cellpadding="0" cellspacing="0" border="0" class="table table-striped " >
                           <thead>
                                   <tr>
                                       <th>Scrip</th>
                                       <th>Option Position</th>
                                       <th>Entry Date</th>
                                       <th>Exit Date</th>
                                       <th>Performance</th>
                                       <th>Comment</th>                                       
                               </tr>
                       </thead>
                       <tbody >
                           <tr >
                                   <td style="text-align: left"> BankNifty @ 19500<br>
                                        </td>
                                     <td style="text-align: center">19600 PE +40 <br> 
                                        19400 PE -80 <br> 
                                        19200 PE 40
                                   </td>
                                       <td style="text-align: center">03 oct 2016</td>
                                       <td style="text-align: center">06 oct 2016</td>
                                       <td style="text-align: center">3500</td>
                                      <td> </td>
                                   </tr>  
                           <tr >
                                   <td style="text-align: left"> JustDial @ 478<br>
                                        </td>
                                     <td style="text-align: center">500 CE +800 <br> 
                                        560 CE -2400 <br> 
                                        420 PE 800 Protection
                                   </td>
                                       <td style="text-align: center">12 Sep 2016</td>
                                       <td style="text-align: center">22 sep 2016</td>
                                       <td style="text-align: center">-700</td>
                                      <td> </td>
                                   </tr>  
                            <tr >
                                   <td style="text-align: left"> BankNifty @ 20258<br>
                                        </td>
                                     <td style="text-align: center">20200 PE +40 <br> 
                                        19900 PE -120 <br> 
                                   </td>
                                       <td style="text-align: center">09 Sep 2016</td>
                                       <td style="text-align: center">15 Sep 2016</td>
                                       <td style="text-align: center">-1700</td>
                                      <td> </td>
                                   </tr>  
                        
                                <tr >
                                    <td style="text-align: left"> BankNifty @ 20080<br>
                                        </td>
                                     <td style="text-align: center">20100 CE +40 <br> 
                                        20300 PE -80 <br> 
                                     20500 PE +40 <br></td>
                                       <td style="text-align: center">07 Sep 2016</td>
                                       <td style="text-align: center">08 Sep 2016</td>
                                       <td style="text-align: center">1848</td>
                                      <td> </td>
                                   </tr>  
                    
                            <tr >
                                   <td style="text-align: left">Nifty @ 8658 BankNifty @ 18862<br>
                                        </td>
                                     <td style="text-align: center">BankNifty 19100 CE -80 <br> 
                                       Nifty 8700 CE 75 <br> 
                                    <br></td>
                                       <td style="text-align: center">16 AUG 2016</td>
                                       <td style="text-align: center">18 AUG 2016</td>
                                       <td style="text-align: center">-8230</td>
                                      <td> </td>
                                   </tr>  
                    
                           <tr >
                                   <td style="text-align: left"> BankNifty @ 18862<br>
                                        </td>
                                     <td style="text-align: center">18400 PE +40 <br> 
                                        18600 PE -80 <br> 
                                     18800 PE +40 <br></td>
                                       <td style="text-align: center">10 AUG 2016</td>
                                       <td style="text-align: center">11 AUG 2016</td>
                                       <td style="text-align: center">2150</td>
                                      <td> </td>
                                   </tr>  
                  
                            <tr >
                                   <td style="text-align: left"> BankNifty @ 18622<br>
                                        </td>
                                     <td style="text-align: center">18600 PE +40 <br> 
                                        18500 PE -80 <br> 
                                     18400 PE +40 <br></td>
                                       <td style="text-align: center">04 AUG 2016</td>
                                       <td style="text-align: center">04 AUG 2016</td>
                                       <td style="text-align: center">1206</td>
                                      <td> </td>
                                   </tr>  
                            <tr >
                                   <td style="text-align: left"> BankNifty @ 18876<br>
                                        </td>
                                     <td style="text-align: center">19000 CE +40 <br> 
                                        19400 CE -80 <br> 
                                     19800 CE +40 <br></td>
                                       <td style="text-align: center">02 AUG 2016</td>
                                       <td style="text-align: center">03 AUG 2016</td>
                                       <td style="text-align: center">-760</td>
                                      <td> </td>
                                   </tr>  
                               <tr >
                                   <td style="text-align: left"> KPIT @ 132<br>
                                           IV difference 5%  </td>
                                     <td style="text-align: center">125 PE +4000 <br> 
                                           115 PE -8000 <br> </td>
                                       <td style="text-align: center">20 JUL 2016</td>
                                       <td style="text-align: center">21 JUL 2016</td>
                                       <td style="text-align: center">-2729</td>
                                      <td> </td>
                                   </tr>                                               
                              
                               <tr>
                                       <td style="text-align: left"> Wipro @ 554<br>
                                           IV difference 5% <br>
                                       </td>
                                       <td >
                                            530 PE +1000 <br> 
                                           500 PE -2000 <br>
                                       </td>
                                       <td>19 JUL 2016</td>
                                       <td>20 JUL 2016</td>
                                       <td>5250</td>
                                      <td> </td>
                                   </tr>
                               <tr>
                                       <td style="text-align: left">  VEDL @ 163<br>
                                       IV difference 5% <br>
                                          
                                       </td>
                                       <td> 155 PE +6000 <br> 
                                           145 PE -12000 <br>
                                            190 CE 6000 Protection</td>
                                       <td>14 JUL 2016</td>
                                       <td>19 JUL 2016</td>
                                       <td>-4250</td>
                                      <td>Mistake: Heavy premium protection(1.35*6000) </td>
                                   </tr>
                              <tr>
                                       <td style="text-align: left"> PNB @ 129<br>
                                          IV difference 5% <br>
                                          </td>
                                          <td> 120 PE +7000 <br> 
                                           110 PE -21000 <br>
                                            145 CE 7000 Protection</td>
                                       <td>12 JUL 2016</td>
                                       <td>14 JUL 2016</td>
                                       <td>8450</td>
                                      <td></td>
                                   </tr>
                                   <tr>
                                       <td style="text-align: left"> TATAMOTORS @ 485<br>
                                           IV difference 12% <br>
                                           </td>
                                           <td> 460 PE +1500 <br> 
                                           430 PE -4500</td>
                                       <td>21 JUN 2016</td>
                                       <td>29 JUN 2016</td>
                                       <td>11400</td>
                                      <td></td>
                                      
                                  
                                   </tr>
                                  <tr>
                                       <td style="text-align: left"> MOTHERSUMI @ 301.85<br>
                                           IV difference 20% <br>
                                            </td>
                                            <td>
                                                300 PE +3000 <br> 
                                           270 PE -12000
                                            </td>
                                       <td>23 JUN 2016</td>
                                       <td>28 JUN 2016</td>
                                       <td>31425</td>
                                       <td>-</td>                                        
                                  </tr>
                                   <tr>
                                       <td style="text-align: left"> PNB @ 105<br>                    
                                          </td>
                                          <td>102.5 CE +4000 <br> 
                                           105 CE -8000 <br>
                                         107.5 CE +4000<br></td>
                                       <td>29 JUN 2016</td>
                                       <td>30 JUN 2016</td>
                                       <td>4000</td>
                                       <td>-</td>                                        
                                  </tr>
                                  <tr>
                                       <td style="text-align: left"> Mcleod Russel @ 187<br>                
                                           </td>
                                           <td>
                                               190 CE +2200 <br> 
                                           200 CE -4400 <br>
                                         210 CE +2200<br>
                                           </td>
                                       <td>27 JUN 2016</td>
                                       <td>30 JUN 2016</td>
                                       <td>2420</td>
                                       <td>-</td>                                        
                                  </tr>
                                    <tr>
                                       <td style="text-align: left"> UNIONBANK @ 115<br>        
                                           </td>
                                           <td>110 PE +3000 <br> 
                                           105 PE -6000 <br>
                                        100 PE +3000 <br></td>
                                       <td>13 MAY 2016</td>
                                       <td>26 MAY 2016</td>
                                       <td>-1350</td>
                                       <td>Day before expiry, Price was 105 and its expiry close was 110.20</td>                                        
                                  </tr>
                                   <tr>
                                       <td style="text-align: left"> IBULHSGFIN @ 671<br>                                   
                                           </td>
                                           <td>680 CE +800 <br> 
                                           700 CE -1600 <br>
                                         720 CE +800<br></td>
                                       <td>24 APR 2016</td>
                                       <td>28 APR 2016</td>
                                       <td>6480</td>
                                       <td>-</td>                                        
                                  </tr> 
                       </tbody>
                   </table>
                     </form>
               </div>
               
            
           </div>
           
 </div>   
                 <?php
                
 include ("./html/footer.html");
        ?>
               
                 
            
         
      
</body>
</html>



