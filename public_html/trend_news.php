   <!doctype html>
<?php
include("header.php"); 
//include("session_check.php");
require 'db_connect.php';
mysqli_set_charset($con,'utf8');
        // Check connection
                
                    
            
   ?>
          
<html>
  <head>
    <title>Bliss Trend</title>    
    <style>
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
    .footer1{
    
   position: relative;
   padding-top: 500px;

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
   padding-top: 500px;

}      
            }   
     
    </style>
  </head>
  
  <body>       
  <div class="row  wrap">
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
      
  <div class="col-lg-8 col-md-8 col-sm-8 ">
      
      <div class="title_all text-center "  <span style="padding-right: 30px"> BlissTrend  </span>   <small style="color:white">We provide stock target and stop loss guidance</small>
      
          <div class="pull-right"><?php
          
            $file_path3 = "//192.168.119.24/tempBliss_192.168.105.174_spider/blisstrend";
 $files1 = scandir($file_path3, SCANDIR_SORT_DESCENDING);
 //echo serialize($files1);
 $file_path2 = "//192.168.119.24/tempBliss_192.168.105.174_spider/blisstrend/".$files1[0];
              if (file_exists($file_path2)) {
                  date_default_timezone_set('Asia/Kolkata');
                  echo "Last updated : " . date ("d M Y|h:iA", filemtime($file_path2));
              }
              ?>   
        </div>
          
        
      </div>
      <ul class='nav nav-tabs'>
                <li ><a href='Imbalance_vol_spread.php'>Call Spread</a></li>
                <li ><a href='Imbalance_put_spread.php'>Put Spread </a></li>
                <li ><a href='BlissIVSpread.php'>Spread</a></li>
                 <li ><a href='Blisslivestrategy.php' >Strategy Advisor</a></li>
                  <li class='active'><a href='trend_news.php'>BlissTrends</a></a></li>
                             
                  
            </ul>
      <div>
           <table  class="table table-striped">
          <thead>
               <tr class="BlissColor" >                
                    <td class="tr1" align="center">Scrip </td>
                    <td class="tr1" align="center">B/S</td>
                    <td class="tr1" align="center">Target</td>
                    <td class="tr1" align="center">SL</td>
                    <td class="tr1" align="center">TSL</td>
                    <td class="tr1"  align="center">Supports</td>
                    <td  class="tr1"  align="center">Resistances</td>
                    <td  class="tr1" style="width: 35%" align="center">Comments </td>
            <!--        <td  class="tr1" style="width: auto" align="center">For Delta Hedger's</td>-->
                </tr> 
                <?php
           /*         $sql = "SELECT * FROM `trend`";
                  $result=mysqli_query($con,$sql); //excute query        
            $n=mysqli_num_rows($result); // give number of rows   
                if($n>0)
                {
                    while($row=mysqli_fetch_row($result)) //fetch row one by one in loop
                    {
                        echo " <tr >                
                    <td >".$row[0]."</td>                        
                    <td >".$row[1]."</td>
                    <td >".$row[2]."</td>
                    <td >".$row[3]."</td>
                    <td >".$row[4]."</td>                   
                    <td>".$row[5]."</td>
                    <td>".$row[6]."</td>
                    <td>".$row[7]."</td>
                   
                </tr>";

                    }
                }
            */
                ?>
                <h1>Coming Soon..</h1>
          </thead>
       </table>  
      </div>
     
                                
          
    <!--  <h6> TSL = Trading Stop Loss, SL = Stop Loss,H = Hold, S = Sell, B = Buy <br><br>
          
         
          <div class="row">
            <div class="col-lg-2 BlissColor"> Disclaimer :
            </div>
            <div class="col-lg-10 ">  

               <span class="glyphicon glyphicon-ok"> </span>We hold most of above positions in our proprietary account.<br>

                <span class="glyphicon glyphicon-ok"> </span> All prices targets and SLs are based on equity closing price basis.<br>

                <span class="glyphicon glyphicon-ok"> </span>This system works best if applied with high level of discipline and money management.<br>               
             
            </div>
              
          </div></h6>-->
     </div>
  <div class="col-lg-2 ">  </div>
</div>
<?php
include("html/footer.html");
?>
       
  </body>
</html>

