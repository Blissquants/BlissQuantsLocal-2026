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
             <script type="text/javascript" language="javascript" src="bootstrap-3.3.4-dist/js/jquery.ticker.min.js"></script>
         <link href="//netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css" rel="stylesheet">
          <script type="text/javascript" language="javascript" src="bootstrap-3.3.4-dist/js/jquery.carouFredSel-6.0.4-packed.js"></script>
         <script type="text/javascript" language="javascript" src="bootstrap-3.3.4-dist/js/news-ticker.js"></script>
        <style>
             h6{
                  font-family:'Open Sans','Verdana';
             }
             .a1:visited{
                color:rgb(132,194,37);
                }
                .a1:hover{
                    color:white;
                }
              .panel-body1{
                    font-size: 13px;
                    padding : 0;
                }
                
         </style>
       
                
    </head>
    <body>         
       <div class="row wrap">
                <div class="col-lg-2 col-md-2 col-sm-2">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle  btn-lg" data-toggle="collapse" data-target=".bliss-data-menu">
                           
                           
                             <span class="title_all">Service-Menu</span><span class="glyphicon glyphicon-th"></span>
                                   
                        </button>
                    </div> 
                    <div class="navbar-collapse collapse bliss-data-menu">
                     <ul class="nav nav-stacked nav-pills">
                        <li ><a href="BlissCoach.php"  >BlissDelta</a></li>
                         <li><a href="BlissInvestment.php" >BlissFund</a></li>
                        <li ><a href="BlissCall.php">BlissCall</a></li>                    
                      
                        <li><a href="BlissKB.php" class="active">BlissBlog</a></li>
                        <li><a href="BlissFAQ.php" >FAQ</a></li>                           
                     </ul>
                         </div>
                 </div>
              <div class="col-lg-8 col-md-8 col-sm-8 container">   
          
                <div class="title_all text-center" >
                   BlissBlog
                   
               </div>
             
               
               
                  
 
      
            <div class="col-lg-11 col-md-10">
                
                  <div class="post-preview">
                   
                        <h4 class="">
                             <a href="http://blog.blissquants.com/2016/07/indian-gst-faq.html" class="a1" target="_blank">
                           Indian GST - FAQ</a>
                        </h4>                      
                   
                    <div class="panel-body">
                   1.    What is the GST?....... <a href="http://blog.blissquants.com/2016/07/indian-gst-faq.html" class="a1" target="_blank">Read more</a>
					 </div><br>
					  <i class='panel-body1'>Posted by   Falguni Vahora on July 21, 2016</i>	
                </div>
                <hr>
                   <div class="post-preview">
                   
                        <h4 class="">
                             <a href="http://blog.blissquants.com/2016/06/DeltaNeutralMethodologies.html" class="a1" target="_blank">
                           Delta Neutral methodologies in option delta hedging technique</a>
                        </h4>                      
                   
                    <div class="panel-body">
                    Let us first understand what a Delta hedging technique is.It is an options strategy that aims to hedge the risk associated with price movements in the underlying asset by offsetting long and short positions.... <a href="http://blog.blissquants.com/2016/06/DeltaNeutralMethodologies.html" class="a1" target="_blank">Read more</a>
					 </div><br>
					  <i class='panel-body1'>Posted by  Rupak Shah on June 01, 2016</i>	
                </div>	
                
                <hr>
                <div class="post-preview">
                   
                        <h4 class="">
                             <a href="http://blog.blissquants.com/2016/03/capital-market-trading-elemental_27.html" class="a1" target="_blank">
                           Capital market trading elemental </a>
                        </h4>                      
                   
                    <div class="panel-body">
                      When one thinks of the stock market, mostly one of these two thoughts come in mind; Warren Buffet or Speculation! If a person possesses knowledge.... <a href="http://blog.blissquants.com/2016/03/capital-market-trading-elemental_27.html" class="a1" target="_blank">Read more</a>
					 </div><br>
					  <i class='panel-body1'>Posted by  Falguni Vahora on March 29, 2016</i>	
                </div>	
                
                <hr>
                <div class="post-preview">
                   
                        <h4 class="">
                             <a href="http://blog.blissquants.com/2016/01/blissquants-trading-philosophy.html" class="a1" target="_blank">
                           BlissQuants trading philosophy </a>
                        </h4>                      
                   
                    <div class="panel-body">
                     The term “trading�? simply means “exchanging one item for another�?. We usually understand this to be the exchanging of goods for money or in other words, buying something.... <a href="http://blog.blissquants.com/2016/01/blissquants-trading-philosophy.html" class="a1" target="_blank">Read more</a>
					 </div><br>
					  <i class='panel-body1'>Posted by  Falguni Vahora on January 04, 2016</i>	
                </div>
                <hr>
			
             
                 
              
               
            </div>
       
    
 
                               
                          
             
                
                <br> <br>
                  <br> <br>
                    <br> <br>
             <!--   
               <div class="col-lg-10 panel-heading title_all text-center"> Coming soon...   <br>  <br>
                
                   <div class="panel-body text-center" style = "width:60%;margin-left: 20%">  
                        <br>
                      <div class="progress">
                          
  <div class="progress-bar progress-bar-striped active" role="progressbar"
  aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width:75%">
    75%
   </div>
                         
  </div>
</div>
                   <br>
                   

           </div> -->
             
           </div>
            <div class="col-lg-2">

            </div>
      	</div>
    
       <div id="wrapper1" class="footer panel-body">
			
			<?php
                                      include 'news_ticker_footer.php';
                        ?>
		</div>
			
			
	
   <?php
     
        include("html/footer.html");
        ?>     
        
         
        
        
        
        
</body>
</html>




