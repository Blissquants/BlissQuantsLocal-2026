<!doctype html>
<?php
include("header.php");
//include 'newsticker_read.php';
    //  include("session_check.php");
 //include("html/BlissEventCalendar.html");   
 date_default_timezone_set('Asia/Kolkata');
  $current_date = date('H:i');
  $day=date('D');
//echo $current_date;
        ?>
 <html>
  <head>
    <title> BlissQuants - Delta Hedging | Fund Management </title>
    <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
   <script type="text/javascript" language="javascript" src="js/jquery.js"></script>
   <script src="js/jquery-ui.js"></script>
    <script src="js/dateformat.js"></script>
    <script src="js/script.js"></script>
     <script src="js/BlissEventCalendar.js"></script>
     
      <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>
          <link rel="stylesheet" type="text/css" href="css/BlissEventCalendar.css" />
      <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">      
    
     <style>
         .tab-pane{
             background-color: transparent !important;             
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
    <body >   
     
        <div class="row wrap">
           
             <div class="col-lg-2 col-md-2 col-sm-2">
                
                   <div class="navbar-header">
                        <button type="button" class="navbar-toggle  btn-lg" data-toggle="collapse" data-target=".bliss-data-menu">
                            <span class="title_all">Data-Menu</span><span class="glyphicon glyphicon-th"></span>
                        </button>
                    </div> 
                    <div class="bliss-data-menu">
                    <ul class="nav nav-stacked nav-pills">
                       <li><a  href="BlissDelta_Data.php" >Delta DashBoard</a></li>
                    <li><a  href="BlissIVHighLow.php" >Implied Volatality</a></li> 
                       
                        <li><a  href="BlissIVSpread.php" >Spread</a></li>                        
                        
                        <li><a  href="BlissSuddenMovement.php">Intra day Stock Movement</a></li>
                        <li><a  href="BlissMarginCalculator.php">Margin Calculator</a></li> 
                          <li><a  href="Bliss_Daily_m2m_login.php">Daily M2M</a></li>
                    </ul>  
                            <?php
//                                    include 'Delta_left_panel.php';
//                            ?>
                        </div>
                 </div>
            
               
<div class="col-lg-8 col-md-8 col-sm-8 text-center "> 
    <div class="row title_all text-center " >
                Bliss Calendar Spread
               <span  class="blink small_font pull-right" id="event_update">
            </div>
           
             

    
      
        <div class="row">
            <div class=" col-lg-10 col-lg-offset-1 " >
                <form class="form-inline" role="form">    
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
                </form>     
              <div >            
                <table id="eventcalander-grid"  cellpadding="0" cellspacing="0" border="0" class=" table table-striped text-center ex1 "  >
                    <thead >
                        <tr>
                            <th >Scrip</th>
                            <th >Current Month IV</th>
                            <th>Next Month IV</th>
                            <th>Current Spread</th>
                            <th>High Spread</th>
                            <th>Low Spread</th>
                        </tr>
                    </thead>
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



