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
        <title>Bliss Earnings</title>          
           <link rel="stylesheet" href="css/jquery-ui.css" /><!-- for datepicker UI--->        
            <script type="text/javascript" language="javascript" src="bootstrap-3.3.4-dist/js/jquery.carouFredSel-6.0.4-packed.js"></script>
         <script type="text/javascript" language="javascript" src="bootstrap-3.3.4-dist/js/news-ticker.js"></script>
    </head>
    <body>         
            <div class="row wrap">
                <div class="col-lg-2 col-md-2 col-sm-2">
                     <ul class="nav nav-stacked nav-pills">
                       
                        <li ><a href="BlissCoach.php"  >BlissDelta</a></li>
                         <li><a href="BlissInvestment.php" >BlissFund</a></li>
						  <li><a href="trend_news.php">BlissTrend</a></li>
                        <li ><a href="BlissCall.php">BlissCall</a></li>                    
                      
                        <li><a href="BlissKB.php" >BlissBlog</a></li>
                        <li><a href="BlissFAQ.php" class="active" >FAQ</a></li>                           
                     </ul>
                 </div>
           <div class="col-lg-8 col-md-8 col-sm-8">   
             <!-- <div class="panel">
       <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
    <div class="panel-heading" role="tab" id="headingThree">
      <h4 class="panel-title">       
          BlissDelta FAQ    <i class="indicator glyphicon glyphicon-chevron-down  pull-right"></i>     
      </h4>
    </div>
           </a>
    <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
      <div class="panel-body">-->
             <div class="title_all text-center" style="padding-left:170px;">
                   Bliss FAQ'S
                   <div class="blink small_font pull-right"> <blink><?php
          
              ?>   </blink> 
        </div>
               </div>
             <div>
                 <div class="panel-group" id="accordion2" role="tablist">
                    <div class="panel">
                       <a class="collapsed" data-toggle="collapse" data-parent="#accordion2" href="#collapseSix1" aria-expanded="false" aria-controls="collapseSix1">
                    <div class="panel-heading" role="tab" id="headingSix">
                      <h4 class="panel-title">
                       	What is Quants? <i class="indicator glyphicon glyphicon-chevron-down  pull-right"></i>
                      </h4>
                    </div>
                           </a>
                    <div id="collapseSix1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix1">
                      <div class="panel-body">
                           Quants - A short for quantitative analysts. In simple term, Quants use computers to tell what to buy and sell in stock market.<br>
                           A Quantitative analysis is a financial analysis technique that seeks to understand behavior by using complex mathematical and statistical modeling, measurement and research. By assigning a numerical value to variables, quantitative analysts try to replicate reality mathematically.
                        </div>
                    </div>
                  </div>
        
          
                    <div class="panel">
                       <a class="collapsed" data-toggle="collapse" data-parent="#accordion2" href="#collapseSix2" aria-expanded="false" aria-controls="collapseSix2">
                    <div class="panel-heading" role="tab" id="headingSix2">
                      <h4 class="panel-title">
                          Who is benefitted using BlissQuants data? <i class="indicator glyphicon glyphicon-chevron-down  pull-right"></i>
                      </h4>
                    </div>
                           </a>
                    <div id="collapseSix2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix2">
                      <div class="panel-body">
                         Each person who trades in Equity, Future and option in Indian stock market is benefitted through analyzed quantified data. It educates traders and investors to decide on when to enter, profit booking and when to exit.
                        </div>
                    </div>
                  </div>
              
              
                  <div class="panel">
                       <a class="collapsed" data-toggle="collapse" data-parent="#accordion2" href="#collapseSix3" aria-expanded="false" aria-controls="collapseSix3">
                    <div class="panel-heading" role="tab" id="headingSix3">
                      <h4 class="panel-title">
                           What kind of financial data analysis BlissQuants does? <i class="indicator glyphicon glyphicon-chevron-down  pull-right"></i>
                      </h4>
                    </div>
                           </a>
                    <div id="collapseSix3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix3">
                      <div class="panel-body">
                        BlissQuants does historical data analysis of stock price. We analyze companies’ quarterly results and project possible stock price change range on result day. We explore Nifty movement correlation with India VIX. We keep a track of all financial events locally and globally which can impact Indian stock market. Implied volatility is an essential ingredient to the option pricing Black and Scholes model. We analyze historical IV of option and compute its peak and bottom. This greatly helps option delta hedgers.
                        </div>
                    </div>
                  </div>
             
                  <div class="panel">
                       <a class="collapsed" data-toggle="collapse" data-parent="#accordion2" href="#collapseSix4" aria-expanded="false" aria-controls="collapseSix4">
                    <div class="panel-heading" role="tab" id="headingSix4">
                      <h4 class="panel-title">
                         What is BlissCalc ? <i class="indicator glyphicon glyphicon-chevron-down  pull-right"></i>
                      </h4>
                    </div>
                           </a>
                    <div id="collapseSix4" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix4">
                      <div class="panel-body">
                BlissCalc is an option calculator tool. It generates option strategy based on live option data. It helps in analyzing option position in simplify manner and very quickly.  

                        </div>
                    </div>
                  </div>
             
                  <div class="panel">
                       <a class="collapsed" data-toggle="collapse" data-parent="#accordion2" href="#collapseSix5" aria-expanded="false" aria-controls="collapseSix5">
                    <div class="panel-heading" role="tab" id="headingSix5">
                      <h4 class="panel-title">
                            What is BlissVol? <i class="indicator glyphicon glyphicon-chevron-down  pull-right"></i>
                      </h4>
                    </div>
                           </a>
                    <div id="collapseSix5" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix5">
                      <div class="panel-body">
                      A big event in stock market generates panic. Panic results into high option premium based on bullish or bearish view of the market. That makes market more volatile. We do implied volatility analysis of ATM (At-The-Money) options. BlissVol- Bliss Implied Volatility tool helps Option traders and delta hedgers to create long and short gamma position in delta hedging work.  
                      </div>
                    </div>
                  </div>
             
                    <div class="panel">
                       <a class="collapsed" data-toggle="collapse" data-parent="#accordion2" href="#collapseSix6" aria-expanded="false" aria-controls="collapseSix6">
                    <div class="panel-heading" role="tab" id="headingSix6">
                      <h4 class="panel-title">
                        What is BlissDelta? <i class="indicator glyphicon glyphicon-chevron-down  pull-right"></i>
                      </h4>
                    </div>
                           </a>
                    <div id="collapseSix6" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix6">
                      <div class="panel-body">
                             	BlissDelta is an option delta hedging team at BlissQuants. We trade in options using delta hedging techniques. We do coach beginners and make them proficient delta hedgers.

                      </div>
                    </div>
                  </div>
                     <div class="panel">
                       <a class="collapsed" data-toggle="collapse" data-parent="#accordion2" href="#collapseSix7" aria-expanded="false" aria-controls="collapseSix7">
                    <div class="panel-heading" role="tab" id="headingSix7">
                      <h4 class="panel-title">
                        What is BlissFund services? <i class="indicator glyphicon glyphicon-chevron-down  pull-right"></i>
                      </h4>
                    </div>
                           </a>
                    <div id="collapseSix7" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix7">
                      <div class="panel-body">
                             	BlissFund is a trend research team at BlissQuants. We identify the stock trend using trend following methods. Trend following is an investment strategy based on the technical analysis of market prices. BlissFund is an endeavor specially designed to enhance the wealth of investors in limited segments. The service is primarily focused on disciplinary trading with strict controlled over loss. We try to take advantage of these market trends by observing the current direction and using this to decide whether to buy or sell.
                                <br>  We research number of different techniques, calculations and time-frames that may be used to determine the general direction of the market to generate a trade signal, these including the current market price calculation, moving averages, momentum and channel breakouts. Traders who employ our BlissFund strategies do not aim to forecast or predict specific price levels; they simply jump on the trend and ride it. 

                      </div>
                    </div>
                  </div>
                              
                  <div class="panel">
                       <a class="collapsed" data-toggle="collapse" data-parent="#accordion2" href="#collapseSix8" aria-expanded="false" aria-controls="collapseSix8">
                    <div class="panel-heading" role="tab" id="headingSix8">
                      <h4 class="panel-title">
                        What is BlissCall? <i class="indicator glyphicon glyphicon-chevron-down  pull-right"></i>
                      </h4>
                    </div>
                           </a>
                    <div id="collapseSix8" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix8">
                      <div class="panel-body">
                          We share what we trade. BlissCall service will provide insight about our live option hedging positions. We also help you manage your option position with the volatility of the market.
     
                          
                      </div>
                    </div>
                  </div>
        
                </div>
             </div>
         
        </div>
  
        <!--  </div>
          
                
                </div>-->
            <div class="col-lg-2">

            </div>
        </div>  
        <div id="wrapper1" class="footer1 panel-body">
			
			<?php
                                include 'news_ticker_footer.php';
                        ?>
		</div>        
</body>
</html>


<?php
       
        include("html/footer.html");
        ?>

