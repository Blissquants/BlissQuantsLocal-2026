<?php
include("header.php");
?>
<style>
    .dynamicTile .col-sm-2.col-xs-4{
    padding:5px;
}

.dynamicTile .col-sm-4.col-xs-8{
    padding:5px;
}

#tile1{
  //  background: rgb(0,172,238);
     background-color: rgb(132,194,37);
}

#tile2{
  //  background: rgb(243,243,243);
     background-color: rgb(132,194,37);
}

#tile3{
  //  background: rgb(71,193,228);
     background-color: rgb(132,194,37);
}

#tile4{
   /* background-image: url('http://handsontek.net/demoimages/tiles/facebook.png');
    background-size: cover;*/
     background-color: rgb(132,194,37);
}

#tile5{
 //   background: rgb(175,26,63);
     background-color: rgb(132,194,37);
}

#tile6{
  //  background: rgb(62,157,215);
     background-color: rgb(132,194,37);
}

#tile7{
   // background: white;
     background-color: rgb(132,194,37);
}

#tile8{
   // background: rgb(209,70,37);
     background-color: rgb(132,194,37);
}

#tile9{
   // background: rgb(0,142,0);
     background-color: rgb(132,194,37);
}

#tile10{
   // background: rgb(0,93,233);
     background-color: rgb(132,194,37);
}

.tilecaption{
     height: 100%;
    width: 100%;
    position: relative;
    top: 50%;
    transform: translateY(-50%);
    -webkit-transform: translateY(-50%);
    -ms-transform: translateY(-50%); 
    margin:0!important;
    text-align: center;
    
    color:white;
    background-color: rgb(58,53,49);
    font-family: Segoe UI;
    font-weight: lighter;
    font-size: 35px;
    font-weight: bold;
    -webkit-transition: opacity 0.5s ease-in-out;
    -moz-transition: opacity 0.5s ease-in-out;
    -ms-transition: opacity 0.5s ease-in-out;
    -o-transition: opacity 0.5s ease-in-out;
    transition: opacity 0.5s ease-in-out;
  /* ...and now for the proper property */
  transition:.5s;
}
.img-responsive2{
    height: 150px;
    width : 150px;
}
a:hover{   
    color:white;
    background-color: red;
   
}

.tilecaption:hover{  
     height: 100%;
    width: 100%;
   color:black;
     transform: translateY(-50%);
    -webkit-transform: translateY(-50%);
    -ms-transform: translateY(-50%); 
 background-color: rgb(132,194,37);
     position: relative;
    top: 50%;
    
   
}

    </style>

    <script>
        $( document ).ready(function() {
   /* $(".tile").height($("#tile1").width());
    $(".carousel").height($("#tile1").width());
     $(".item").height($("#tile1").width());*/
        
        $(".tile").height(250);
    $(".carousel").height(250);
     $(".item").height(250);
     
    $(window).resize(function() {
    if(this.resizeTO) clearTimeout(this.resizeTO);
	this.resizeTO = setTimeout(function() {
		$(this).trigger('resizeEnd');
	}, 10);
    });
    
    $(window).bind('resizeEnd', function() {
    	$(".tile").height($("#tile1").width());
        $(".carousel").height($("#tile1").width());
        $(".item").height($("#tile1").width());
    });

});

         
</script>

<div class="row wrap">
<div class="col-lg-2 col-md-2 col-sm-2">
                
                   <div class="navbar-header">
                        <button type="button" class="navbar-toggle  btn-lg" data-toggle="collapse" data-target=".bliss-data-menu">
                            <span class="title_all">Data-Menu</span><span class="glyphicon glyphicon-th"></span>
                        </button>
                    </div> 
                    <div class="navbar-collapse collapse bliss-data-menu">
                         <ul class="nav nav-stacked nav-pills">
                       <li><a  href="BlissDelta_Data.php" >Delta DashBoard</a></li>
                    <li><a  href="BlissIVHighLow.php" >Implied Volatality</a></li> 
                       
                        <li><a  href="BlissIVSpread.php" >Spread</a></li>                        
                        
                        <li><a  href="BlissSuddenMovement.php">Stock Movement</a></li>
                        <li><a  href="BlissMarginCalculator.php">Margin Calculator</a></li> 
                        <li><a  href="Bliss_Daily_Data_Display.php">Daily M2M</a></li>
                          <li ><a href="Blisslivestrategy.php"  >Strategy Advisor&nbsp;<img src="images/new.GIF" height="20px" width="40px"></a></li>
                              <li><a href="trend_news.php">BlissTrends&nbsp;<img src="images/new.GIF" height="20px" width="40px"></a></li>
                                  <li><a href="BlissGetButterfly.php">Live Butterfly</a></li>
                    </ul>  
                        </div>
                 </div>
    <!--<div class="col-lg-1 col-md-1 col-sm-1 text-center"></div>-->
<div class="container dynamicTile col-lg-9 col-md-9 col-sm-9 text-center">
    
     <div class="row title_all text-center">
              Seasonal Desk
               <span  class="small_font pull-right" ></span>
            </div>
    <ul class='nav nav-tabs'>
                <li ><a href='Imbalance_vol_spread.php'>Call Spread</a></li>
                <li ><a href='Imbalance_put_spread.php'>Put Spread </a></li>
                <li ><a href='BlissIVSpread.php'>Spread</a></li>
                 <li ><a href='Blisslivestrategy.php' >Strategy Advisor</a></li>
                  <li ><a href='trend_news.php'>BlissTrends</a></a></li>
                   <li class='active'><a href='blissseasonal.php'>Seasonal Desk</a></li>                
                  
            </ul>
<div class="row ">
   
	<div class="col-sm-3 col-xs-4">
		<div id="tile2" class="tile">
    	 
         <div class="carousel slide" data-ride="carousel">
          <!-- Wrapper for slides -->
          <a href ="BlissIVSpread.php" > <div class="carousel-inner">
           
               <div class="item   active">
              <h3 class="tilecaption">Feel Bearish<br><span style="font-size:120px">?</span>    </h3>
            </div>
               <div class="item">
              <h3 class="tilecaption">Go For Put Spread<img src="season/put_spread.png" class="img-responsive2"/></h3>
            </div>
               
           
          </div></a> 
        </div>
         
		</div>
	</div>
	<div class="col-sm-4 col-xs-4">
		<div id="tile3" class="tile">
    	 
        <div class="carousel slide" data-ride="carousel">
          <!-- Wrapper for slides -->
          <a href ="get_collar.php" > <div class="carousel-inner">
                <div class="item   active">
                    <h3 class="tilecaption">Neutrally Bearish<br><span style="font-size:120px">?</span></h3>
            </div>
               <div class="item">
              <h3 class="tilecaption">Go For Collar<img src="season/collar2.jpg" class="img-responsive2"/></h3>
            </div>
           
              </div></a>
         </div>
		</div>
	</div>
	<div class="col-sm-3 col-xs-4">
		<div id="tile2" class="tile">
    	 
         <div class="carousel slide" data-ride="carousel">
          <!-- Wrapper for slides -->
          <a href ="BlissIVSpread.php" > <div class="carousel-inner">
           
               <div class="item   active">
              <h3 class="tilecaption">Result <br><span style="font-size:120px">?</span>    </h3>
            </div>
               <div class="item">
              <h3 class="tilecaption">Result Strategy<img src="season/Call_back_spread_ratio.jpg" class="img-responsive2"/></h3>
            </div>
               
           
          </div></a> 
        </div>
         
		</div>
	</div>
   <!-- <div class="col-sm-3 col-xs-6">
		<div id="tile5" class="tile">
    	 
         <div class="carousel slide" data-ride="carousel">
       
          <div class="carousel-inner">
            <div class="item active">
              <img src="http://handsontek.net/demoimages/tiles/neews.png" class="img-responsive"/>
            </div>
            <div class="item">
              <img src="http://handsontek.net/demoimages/tiles/neews2.png" class="img-responsive"/>
            </div>
          </div>
        </div>
         
		</div>
	</div>-->
 
</div>
<div class="row">
	<div class="col-sm-4 col-xs-8">
		<div id="tile7" class="tile">
    	 
        <div class="carousel slide" data-ride="carousel">
          <!-- Wrapper for slides -->
          <a href ="BlissGetButterfly.php" > <div class="carousel-inner">
           
               <div class="item  active">
              <h3 class="tilecaption">Stable<br><span style="font-size:120px">?</span></h3>
            </div>
               <div class="item">
                   <h3 class="tilecaption">Go For Butterfly<img src="season/butterfly.jpg" class="img-responsive2"/></h3>
            </div>
          
              </div></a>
         
		</div>
	</div>
        </div>
     <div class="col-sm-4 col-xs-8">
    	<div id="tile8" class="tile">
        
         <div class="carousel slide" data-ride="carousel">
          <!-- Wrapper for slides -->
          <a href ="BlissIVSpread.php" >  <div class="carousel-inner">
          
            <div class="item  active">
                <h3 class="tilecaption">Feel Bullish<br><span style="font-size:120px">?</span></h3>
            </div>
               <div class="item">
                   <h3 class="tilecaption">Go For Call Spread<img src="season/CALL_SPREAD.jpg" class="img-responsive2"/></h3>
            </div>
          </div>
         </div></a>
         
    	</div>
	</div>
	<!--<div class="col-sm-2 col-xs-4">
		<div id="tile8" class="tile">
    	 
         <div class="carousel slide" data-ride="carousel">
          
          <div class="carousel-inner">
            <div class="item active">
                <img src="season/bear.png" class="img-responsive"/>
            </div>
            <div class="item">
               <img src="season/bear.png" class="img-responsive"/>
            </div>
            </div>
         </div>
         
		</div>
	</div>
	
	<div class="col-sm-3 col-xs-6">
		<div id="tile6" class="tile">
    	 
         <div class="carousel slide" data-ride="carousel">
        
          <div class="carousel-inner">
            <div class="item active">
              <img src="http://handsontek.net/demoimages/tiles/skype.png" class="img-responsive"/>
            </div>
            <div class="item">
              <img src="http://handsontek.net/demoimages/tiles/skype2.png" class="img-responsive"/>
            </div>
          </div>
        </div>
         
		</div>-->
	</div>
  
</div>
</div>