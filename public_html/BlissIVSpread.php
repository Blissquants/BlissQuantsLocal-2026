<!doctype html>
<?php
include("header.php");
?>
 <html>
  <head>
    <title> BlissQuants - Delta Hedging | Fund Management </title>
        <link href="css/BlissVolAll.css" rel="stylesheet">  
    <script src="js/jquery-ui.js"></script>    
      <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
               
		<script type="text/javascript" language="javascript" src="js/jquery.js"></script>
                   <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>
     <script type="text/javascript" src="amstockchart/amcharts/amcharts.js"></script>
    <script type="text/javascript" src="amstockchart/amcharts/serial.js"></script>    
        <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">    
    <script src="js/dateformat.js"></script>
       <script src="js/BlissSpread.js"></script>
     
    
     <style>
         .tab-pane{
             background-color: transparent !important;             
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
    .footer1{
    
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
   
     
    /*     .nav-tabs > li.active > a,
.nav-tabs > li.active > a:focus{
    background-color: transparent  !important;
    color: white;
}
.nav-tabs{
    border:none;
}*/




   
/*.btn-default:hover{
    background-color: #84C225 !important;
    color: black !important;  
}
.btn-default:active{
   background-color: #84C225 !important;
}*/
   
     </style>  
  </head>
    <body onload="range_sel('1day');">    
         <div class="row wrap">
            <div id="chartdiv_vol_all"></div>
       
           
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
            
               
<div class="col-lg-8 col-md-8 col-sm-8 text-center "> 
    
    <div class="row title_all text-center " >
                Bliss IV Spread
                <span  class="small_font pull-right" id="" style="color:white">Data May Be Delay by 5-10 Min.</span>
            </div>
    <ul class='nav nav-tabs'>
                <li ><a href='Imbalance_vol_spread.php'>Call Spread</a></li>
                <li ><a href='Imbalance_put_spread.php'>Put Spread </a></li>
                <li class='active'><a href='BlissIVSpread.php'>Spread</a></li>
                 <li ><a href='Blisslivestrategy.php' >Strategy Advisor</a></li>
                  <li ><a href='trend_news.php'>BlissTrends</a></a></li>
                           
                  
            </ul>
            <label class="btn btn-default" >
                <a href="#tab_default_1" data-toggle="tab" > IV Spread </a>
            </label> 

    <label class="btn btn-default" onclick="cal_spread('')">
                <a href="#tab_default_2" data-toggle="tab"> Calendar Spread </a>
            </label> 
              <label class="btn btn-default">
                <a href="#tab_default_3" data-toggle="tab"> Segment Spread </a>
            </label> 
           
    
      
        <div class="tab-content">
              
            <div class="tab-pane active col-lg-10 col-md-10 col-sm-10 col-lg-offset-1 " id="tab_default_1">
                <label id="last_updation">
             
            </label> 

                        <table id="spread-table"   class=" table table-striped text-center">
                                <thead>
                                        <tr>
                                                <th>Script</th>
                                                <th>Strike</th>
                                                <th>vol</th>
                                                <th>spread</th>
                                                <th>premium</th>
                                                <th>options</th>
                                                <th>graph</th>
                                        </tr>
                                </thead>
			</table>
            </div>
            <div class="tab-pane col-lg-8 col-lg-offset-2" id="tab_default_2">
                  
                <label id="last_updation_cal">             </label>
                
<!--                <form class="form-inline" role="form">    
						    <div class="input-group input-group-lg control_color_1">      
                     <div class="input-group-btn " id="b1">                       
                         <input type='button' class="form-control control_color_1" name='b1' onclick="range_sel(this.value)" value="<<" >                        
                     </div>                
                     <div class="input-group-btn " id="range_text">                       
                         <input type='text' size="15" name='day' id='day1' class="form-control control_color_1" placeholder="From"  > -                 
                     </div>   
                     <div class="input-group-btn ">                       
                              <input type='text' size="15"class="form-control control_color_1"  name='day' id='day2' placeholder="To"  >                        
                     </div>     
                     <div class="input-group-btn" id="b2">                       
                         <input type='button' class="form-control control_color_1" name='b2' onclick="range_sel(this.value)" value=">>">                        
                     </div>
                     <div class="input-group-btn" id="b3">                       
                         <input type='button' class="form-control control_color_1" name='b3' onclick="range_sel(this.value)" value="Go">                        
                     </div>
                     <div class="input-group-btn"  width="100%"> 
                         <select name="range" onchange="range_sel(this.value)" class="form-control control_color_1" id="range">                    
                             <option value=""></option>
                             <option value="today" >Today</option>
                             <option value="week" selected="selected">Week</option>
                             <option value="month"> Month</option>
                              <option value="range">Range</option>
                         </select>
                     </div>
                            </div>
                </form>     -->
<input class="form-control control_color_1" id="search1" name="search" placeholder="Search for" onKeyUp ="cal_spread(this.value)" >
                  
              <div >            
                <table id="calendar-table"  cellpadding="0" cellspacing="0" border="0" class=" table table-striped text-center ex1 " >
                    <thead >
                          <tr>
                            <th >Scrip </th>
                            <th >Strike</th>
                            <th>Options</th>
                            <th>Vol</th>
                            <th>Spread</th>
                         
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        
                           $con=mysqli_connect("localhost","root",""); 
                            if (mysqli_connect_errno())
                                {
                                echo "Failed to connect to MySQL: " . mysqli_connect_error();
                                }
                             else 
                                {
                                    $sel_db =  mysqli_select_db($con,"bliss_vol");
                                }
                            $array_spread = array("adanipower_adaniports", "axisbank_icicibank", "hdfcbank_kotakbank", "hdfc_hdfcbank","nifty_banknifty","ongc_gail","pfc_recltd","powergrid_ntpc","relcapital_relinfra","tatamotors_tatamtrdvr");
                            $array_spread_name = array("Adani Power - Adani Ports", "Axis Bank - Icici Bank", "HDFC Bank - Kotak Bank", "HDFC - HDFC Bank","Nifty - Bank Nifty","ONGC - GAIL","PFC - REC Limited","PowerGrid - NTPC","Reliance capital- Reliance Infra","Tata Motors-Tata Motors (DVR)");
                            
                             $sql6 = "SELECT date,time FROM `vol_nifty` order by entry_number DESC limit 1" ;                  //select db

                            $result6 = mysqli_query($con,$sql6);  
                                      $n6=mysqli_num_rows($result6);            
                                      if($n6>0)
                                      {
                                        while($row=mysqli_fetch_row($result6))
                                        {
                                            if($row != null)
                                            { $last_date1 =  $row[0];                //take last date of updation assuming that vol_acc table is updating properly
                                               $datetime = $row[0]." ".$row[1];       //taking last date and time to variable
                                               $last_time=$row[1];  

                                            }
                                         }

                                      }

                                   
                        ?>
                    </tbody>
                </table>
            </div> 
            </div>
                 <div class="tab-pane  col-lg-8 col-md-8 col-sm-8 col-lg-offset-2 " id="tab_default_3">
<!--                <form class="form-inline" role="form">    
						    <div class="input-group input-group-lg control_color_1">      
                     <div class="input-group-btn " id="b1">                       
                         <input type='button' class="form-control control_color_1" name='b1' onclick="range_sel(this.value)" value="<<" >                        
                     </div>                
                     <div class="input-group-btn " id="range_text">                       
                         <input type='text' size="15" name='day' id='day1' class="form-control control_color_1" placeholder="From"  > -                 
                     </div>   
                     <div class="input-group-btn ">                       
                              <input type='text' size="15"class="form-control control_color_1"  name='day' id='day2' placeholder="To"  >                        
                     </div>     
                     <div class="input-group-btn" id="b2">                       
                         <input type='button' class="form-control control_color_1" name='b2' onclick="range_sel(this.value)" value=">>">                        
                     </div>
                     <div class="input-group-btn" id="b3">                       
                         <input type='button' class="form-control control_color_1" name='b3' onclick="range_sel(this.value)" value="Go">                        
                     </div>
                     <div class="input-group-btn"  width="100%"> 
                         <select name="range" onchange="range_sel(this.value)" class="form-control control_color_1" id="range">                    
                             <option value=""></option>
                             <option value="today" >Today</option>
                             <option value="week" selected="selected">Week</option>
                             <option value="month"> Month</option>
                              <option value="range">Range</option>
                         </select>
                     </div>
                            </div>
                </form>     -->
              <div >            
                <table id=""  cellpadding="0" cellspacing="0" border="0" class=" table table-striped text-center ex1 "  >
                    <thead >
                        <tr>
                            <th >Scrip/Scrip</th>
                            <th >Date</th>
                            <th>Time</th>
                            
                            <th>Current IV difference</th>
                            <th>Highest IV difference</th>
                            <th>Lowest IV difference</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                          for($i=0;$i<sizeof($array_spread);$i++)
                                     {
                                         $table_name = "spread_".$array_spread[$i];
                                      $sql3 = "SELECT *,(select ROUND(MAX(abs(vol_difference)),1) from `$table_name` where date = '$last_date1'),(select ROUND(MIN(abs(vol_difference)),1) from `$table_name` where date = '$last_date1') FROM `$table_name` order by id DESC limit 1";

                                      $result3 = mysqli_query($con,$sql3);
                                      $n3=mysqli_num_rows($result3);
                             if($n3>0)
                                {
                                  while($row=mysqli_fetch_row($result3))
                                  {
                                      if($row != null)
                                      {  
                                          $date = new DateTime($row[2]);
                        $date = $date->format('d M Y');
                        ?>
                        <TR>
                            <td><?php echo $row[1];  ?></td>
                            <td><?php echo $date;  ?></td>
                            <td><?php echo $row[3];  ?></td>
                            <td><?php echo abs($row[6]);  ?></td>
                            <td><?php echo $row[7];  ?></td>
                            <td><?php echo $row[8];  ?></td>
                        </TR>
                        <?php
                                      }
                                  }
                                }
                                     }
                        ?>
                    </tbody>
                </table>
            </div>
            </div>
        </div>


          <!--   <form class="form-inline" role="form">    
                      <div class="form-group" id="b1">                       
                            <input type='button' class="form-control control_color_1" name='b1' onclick="range_sel(this.value)" value="<<" >                        
                        </div>             
                      <div class="form-group" id="range_text">                       
                                    <input type='text' class="form-control control_color_1" size="30" name='day' id='day1'   readonly>       -                 
                               </div>  
                        <div class="form-group">                            
                                    <input type='text' class="form-control control_color_1" size="30" name='day' id='day2'   readonly>                        
                               </div>   
                        <div class="form-group" id="b2">                       
                                    <input type='button' class="form-control control_color_1"  name='b2' onclick="range_sel(this.value)" value=">>">                        
                               </div>   
                        
                        <div class="form-group">     
                            <select name="range" class="form-control control_color_1" onchange="range_sel(this.value)" id="range">                    
                            <option value="today" >Today</option>
                            <option value="week" selected="selected">Week</option>
                            <option value="month"> Month</option>
                      
                            </select>
                        </div>
             </form>     
              <div >            
                <table id="eventcalander-grid"  cellpadding="0" cellspacing="0" border="0" class=" table table-striped text-center" width="100%">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Day</th>
                            <th>Expected Time</th>
                            <th>Event</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
             <div class="col-lg-5 text-center" id="wall">
                        <div id="calendar">/div>
                        <div class="square WhiteColor"></div>  Today
                        <div class="square BlissColor"></div> Upcoming Events 
                        <div class="square OldEvent"></div> Old Events
                        <div class="square Holiday"></div> Market Holidays        
                </div>-->
        </div>
        
            
 
        </div>
       <?php
include("html/footer.html");    
?>
    </body>
</html>



