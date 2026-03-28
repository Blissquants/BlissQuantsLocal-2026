   <!doctype html>
<?php


include("header.php"); 
if (isset($_SESSION['leader']) || isset($_SESSION['Admin'])) {
    $leader_logged = $_SESSION['leader'];
    IF ($leader_logged == 'Admin' || $_SESSION['email'] == 'sfalguni.v@gmail.com'  || $_SESSION['email'] == 'vineetjain495@gmail.com') {

        require 'db_connect.php';
mysqli_set_charset($con,'utf8');
          // Check connection
                
                    
            
   ?>
          
<html>
  <head>
    <title>Bliss Trend</title>   
      <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
   <script type="text/javascript" language="javascript" src="js/jquery.js"></script>
   <script src="js/jquery-ui.js"></script>
    <script src="js/dateformat.js"></script>
    <script src="js/script.js"></script>
   
     
      <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>  
        
    <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">      
    <style>
       .table>tbody>tr>th, .table>tbody>tr>td { 
      
        color: white;
        
        border-top: none !important; 
        width:5%;
    
        font-size: 15px;
         padding-bottom: 0px;
         padding-top: 1px;
          text-align: left;
    }
  .table-striped>tbody>tr:last-child>td, 
.table-striped>tbody>tr:last-child>th {
   background-color: rgb(58, 53, 49);
  
   font-size: 13px;
   color: black;
   text-align: center;
   padding: 2px;
     padding-bottom: 0px;
         padding-top: 1px;
   white-space:nowrap;/*width according to table content*/
 }
/*    .table{
         padding-bottom: 1px;
    }*/
      .form-group{
        margin:1px;
    
    }
    .btn-lg{
        padding-left: 0px;
        font-weight: normal;
        font-size: 15px;
    }
    h3{
        margin-top: 0;
    }
    .form-horizontal{
       text-align: left;
    }
    .control_color_1
    {
     background-color: #474545!important;
    color:#ffffff;
      border-radius: 0px;
         border-color: #474545;
         font-weight:normal;
           font-size: 13px;
           height:25px;
            text-align: center;
    }
      .control_color_8
    {
    background-color: rgb(58, 53, 49);
    color:#ffffff;
      border-radius: 0px;
      font-weight:normal;
       border-color: rgb(58, 53, 49);
         font-size: 13px;
         height:25px;
            text-align: center;
           
    }  
.form-control:focus {
  border-color: #84C225;
  
}
      .btn_effect{
     
      margin-top: 2%;
       padding-top: 0px;
       border-radius: 10px; 
       background-color: #474545;
          padding-top: 1px;
     -webkit-transition: all .8s ease-in-out;
    -moz-transition: all .8s ease-in-out; 
      -o-transition: all .8s ease-in-out; 
    height: 50%;
    color:  rgb(132,194,37);
    font-size: 15px;
    }
    .btn_effect:hover{
     background-color: rgb(132,194,37)!important;
     color: white;  
     font-size: 17px;
     text-decoration: none;
 }
 .btn_effect:focus{
     background-color: rgb(132,194,37)!important;
     color: white;  
     font-size: 17px;
     text-decoration: none;
 }
 .button{
    
    position:relative;
    padding-top: 0px;
     width:70%;
     height:80%;
    left:0%;
  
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
    <script>
         $(function()                                                                   //function for date-pick
     {
         $( "#nifty_year" ).datepicker('destroy');
         $( "#nifty_year" ).datepicker({ dateFormat: 'yy m d',yearRange: "2015:2050" , changeYear: true,   background: '#474545', dayNamesMin: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],  });
     }); 
        function validate() {
                var value = document.getElementById('foo').value;
                if(!value.match(/\w+\s\w+\s\w+/)) {
                    alert("invalid");
                    return;
                }
                alert("ok");
            }
        </script>
  </head>
  
  <body>       
  <div class="row  wrap">
          <?php  include("./ADMIN/Left_admin_tab.php"); ?>
      
  <div class="col-lg-8 col-md-8 col-sm-10 ">
      <div class="title_all text-center "  <span style="padding-right: 30px"> Daily Task  </span>   
       <div class="pull-right"><?php
          
           /* $file_path3 = "//192.168.119.24/tempBliss_192.168.105.174_spider/blisstrend";
 $files1 = scandir($file_path3);
 $file_path2 = "//192.168.119.24/tempBliss_192.168.105.174_spider/blisstrend/".$files1[2];
              if (file_exists($file_path2)) {
                  date_default_timezone_set('Asia/Kolkata');
                  echo "Last updated : " . date ("d M Y|h:iA", filemtime($file_path2));
              }*/
              ?>   
        </div>
          
        
      </div>
      <div>
         
           <table  class="table table-striped">
          <thead>
               <tr class="BlissColor" >                
                    <td class="tr1" align="center">Task </td>
                    <td class="tr1"  >link</td>
                    <td class="tr1"  align="center">Status</td>
                   
                </tr> 
                 <tr >                
                    <td class="tr1" align="center">Ip Update </td>
                    <td class="tr1"  ><a href="https://www.google.co.in/search?q=my+ip+address&oq=my+ip%5B&aqs=chrome.1.69i57j0l5.3583j0j7&sourceid=chrome&ie=UTF-8" target="t">Get IP address ||</a><a href="https://sg2plcpnl0050.prod.sin2.secureserver.net:2083/cpsess8023455635/frontend/paper_lantern/index.html?login=1&post_login=69243230427407" target="t">     Go To Remote Server    </a></td>
                    <td class="tr1"  align="center">Manual</td>
                    
                </tr> 
                 <tr >                
                    <td class="tr1" align="center">BhavCopy </td>
                    <td class="tr1"  ></a> <a href="zip_extract.php" target="t">Run Today BhavCopy</a><a href="zip_extract_past.php" target="t"> || Run Yesterday BhavCopy || </a> 
                    
                    
                    
                          <input type="date" name="datee" class="calen"> 
                          <button type="submit" name="sub"  value="submit" class="btn BlissColor">submit</button>
                      </form> 
                     

                          
                     
              
                  </td>
                    <td class="tr1"  align="center">One-Click</td>
                    
                    
                  
                </tr> 
                  <tr >                
                    <td class="tr1" align="center">M2M Data </td>
                    <td class="tr1"  ><a href="daily_m2m_morning_update.php" target="t">Get data || </a> <a href="daily_m2m_morning_update.php" target="t">Run and Submit Position script</a></td>
                    <td class="tr1"  align="center">Manual</td>
                    <td class="tr1"  align="center">
                      
                    </td>
                  
                </tr> 
                  <tr >                
                    <td class="tr1" align="center">IndiaVIX - Nifty Data </td>
                    <td> <form action="py_nse_data.php" method="post" >
                     <input type="text" name="nifty_year"  id="nifty_year" style=" color:#000000" placeholder="Select date">
                    <!--  <input type="text" name="nifty_month"  id="nifty_month" style=" color:#000000" placeholder="Month">
                       <input type="text" name="nifty_date"  id="nifty_date" style=" color:#000000"   placeholder="Date">-->
                       <button type="submit" name="upload_nifty" value="Upload NIfty VIX" class="btn BlissColor" >Upload NSE</button>
                        </form></td>
                    <td class="tr1"  align="center">One-Click</td>
                </tr> 
                <tr >                
                    <td class="tr1" align="center">CBOEVIX Data </td>
                    <td> <form class="form-horizontal" action="bliss_cboevix_insert_auto.php" method="post" >
                     <input type="text" name="cboe_days_before"  id="cboe_days_before" style=" color:#000000" value="0">
                     
                       <button type="submit" name="upload_cboe" value="Upload CBOE" class="btn BlissColor" >Upload CBOE</button>
                        </form></td>
                    <td class="tr1"  align="center">One-Click</td>
                  
                </tr> 
                   <tr >                
                    <td class="tr1" align="center">FII / DII Data </td>
                    <td class="tr1"  ><a href="https://www.nseindia.com/products/content/equities/equities/fii_dii_market_today.htm" target="t">get today Data(NSE)</a><a href="https://www.moneycontrol.com/stocks/marketstats/fii_dii_activity/index.php" target="t"> || get old Data(Moneycontrol)</a></td>
                    <td class="tr1"  align="center">Manual</td>
                  
               
                 <tr >                
                    <td class="tr1" align="center">Result Data /Scrip EVent </td>
                    <td class="tr1"  ><a href="py_result.php" target="t">upload Data</a></td>
                    <td class="tr1"  align="center">One-Click</td>
                  
                </tr> 
                  <tr >                
                    <td class="tr1" align="center">Result Time Data </td>
                    <td class="tr1"  ><a href="ADMIN/Bliss_result_upload.php" target="t">upload Data</a><a href="https://www.bseindia.com/corporates/ann.html" target="t"> || Get Result Time</a></td>
                    <td class="tr1"  align="center">Manual</td>
                  
                </tr> 
                <tr >                
                    <td class="tr1" align="center">Economic Data </td>
                    <td class="tr1"  ><a href="https://tradingeconomics.com/india/calendar" target="t">Get Data </a> || Update data in excel file : \\24localbliss\tempBliss_192.168.105.174_spider\economic\EconomicsData_Upload.xlsx ||<a href="economic_upload.php" target="t">upload Data</a></td>
                    <td class="tr1"  align="center">Complete Manual</td>
                  
                </tr> 
                <tr >                
                    <td class="tr1" align="center">ATM Macro</td>
                    <td class="tr1"  >Login MoneyMaker || Run ATM Portfolio || Open in excel || Run ATM_macro</td>
                    <td class="tr1"  align="center">Complete Manual</td>
                  
                </tr> 
                   <tr >                
                    <td class="tr1" align="center">FO || Lot Size || Market Cap || Sector</td>
                    <td class="tr1"  ><a href="py_fo_data.php" target="t">upload Data</a></td>
                    <td class="tr1"  align="center">One- Click</td>
                  
                </tr> 
            
                 <tr >                
                    <td class="tr1" align="center">Registration Update</td>
                    <td class="tr1"  ><a href="admin/Bliss_update_registration.php" target="t">upload Data</a></td>
                    <td class="tr1"  align="center">One-Click</td>
                  
                </tr> 
                 <tr >                
                    <td class="tr1" align="center">Result OHLC (changes)</td>
                    <td class="tr1"  ><a href="upload_result_ohlc.php" target="t">upload OHLC</a></td>
                    <td class="tr1"  align="center">One-Click</td>
                  
                </tr> 
                 <tr >                
                    <td class="tr1" align="center">Add Script </td>
                    <td> <form class="form-horizontal" action="add_script_auto.php" method="post" >
                     <input type="text" name="add_scripts"  id="add_scripts" style=" color:#000000" value="">
                     
                       <button type="submit" name="add_company" value="Upload CBOE" class="btn BlissColor" >Add script</button>
                        </form></td>
                    <td class="tr1"  align="center">One-Click</td>
                  
                </tr> 
          </thead>
       </table>  
               
                </form>
      </div>
     
                              
          
  
         
        
     </div>
  <div class="col-lg-2 ">  </div>
</div>
<?php
  }}
         else{
             echo "Contact Administration";
         }
include("html/footer.html");
?>
       
  </body>
</html>

