<!doctype html>
<?php
 ob_start(); 
include("header.php");
  if(isset($_SESSION['email']))
         { 
             $leader_logged = $_SESSION['leader'];
IF( $leader_logged == 'Admin'  || $_SESSION['email'] == 'vineetjain495@gmail.com'){
//include 'newsticker_read.php';
    //  include("session_check.php");
 //include("html/BlissEventCalendar.html");   
 date_default_timezone_set('Asia/Kolkata'); // asia time zone
 
         


        
//  $current_date = date('H:i');
//  $day=date('D');
  //session_start();
  require_once  'db_connect.php';
   require_once  './db_connect_server.php';
         $date_today= date('Y-m-d');//,strtotime("-1 days"));  //get previous data to get previous data
        //  $date_today= "2022-06-09";//,strtotime("-1 days"));  //get previous data to get previous data
          
/*insert fii dii data*/
    //on button click get data and redirect to insert page     
    if(isset($_POST['enter'])) 
    {
        $today_date=$_POST['today_date'];
        $fii_data=$_POST['fii_data'];
        $dii_data=$_POST['dii_data'];
     //   session_start();
//$_SESSION['myValue']=$fii_data; 
          header("Location:Bliss_Fii_Dii_Data_Insert.php?today_date=$today_date&fii_data=$fii_data&dii_data=$dii_data");
    }
    if(isset($_POST['cboe_enter']))
    {
        $today_date=$_POST['cboe_today_date'];
        $open=$_POST['cboe_open'];
        $high=$_POST['cboe_high'];
        $low=$_POST['cboe_low'];
        $close=$_POST['cboe_close'];
        header("Location:Bliss_cboevix_insert.php?today_date=$today_date&open=$open&high=$high&low=$low&close=$close");
    }
    if(isset($_POST['nse_insert']))
    {
        $today_date=$_POST['india_vix_date'];
        $indiavix_close=$_POST['indiavix_close'];
        $prev_close=$_POST['indiavix_p_close'];
        $nse_close=$_POST['nse_close'];
        $nse_prev_close=$_POST['nse_p_close'];
         header("Location:Bliss_indiavix_insert.php?today_date=$today_date&close=$indiavix_close&prev_close=$prev_close&nse_close=$nse_close&nse_prev_close=$nse_prev_close");
    }
  if(isset($_POST['delete_fii'])) 
    {
        $today_date=$_POST['today_date'];
       
     //   session_start();
//$_SESSION['myValue']=$fii_data; 
          header("Location:Bliss_Fii_Dii_Data_Insert.php?today_date=$today_date");
    }
    if(isset($_POST['delete_indiavix'])) 
    {
        $today_date=$_POST['today_date'];
       
     //   session_start();
//$_SESSION['myValue']=$fii_data; 
          header("Location:Bliss_indiavix_insert.php?today_date=$today_date");
    }
    if(isset($_POST['delete_cboe'])) 
    {
        $today_date=$_POST['today_date'];
       
     //   session_start();
//$_SESSION['myValue']=$fii_data; 
          header("Location:Bliss_cboevix_insert.php?today_date=$today_date");
    }
     if(isset($_POST['news_insert']))
    {
       
        $date_time=$_POST['date1']."\n";
        $upper_circuit=$_POST['ucircuit']."\n";
        $lower_circuit=$_POST['lcircuit']."\n";
        $life_time_low=$_POST['lifetimelow']."\n";
        $life_time_high=$_POST['lifetimehigh']."\n";
        $wk_high=$_POST['weekhigh']."\n";
        $wk_low=$_POST['weeklow']."\n";
        $security_ban=$_POST['securityban'];
        $newsticker = "news.txt";
        
            $f = fopen($newsticker, "w");
          
             fwrite($f,$date_time);
            fwrite($f,$upper_circuit);
            fwrite($f,$lower_circuit);
            fwrite($f,$life_time_high);
            fwrite($f,$life_time_low);
            fwrite($f,$wk_high);
            fwrite($f,$wk_low);
            fwrite($f,$security_ban);
            fclose($f);
            
            $f = fopen("http://www.blissquants.com/news.txt", "w");
          
             fwrite($f,$date_time);
            fwrite($f,$upper_circuit);
            fwrite($f,$lower_circuit);
            fwrite($f,$life_time_high);
            fwrite($f,$life_time_low);
            fwrite($f,$wk_high);
            fwrite($f,$wk_low);
            fwrite($f,$security_ban);
            fclose($f);
            
            
         
       header("Location:Bliss_upload_data.php");
    }
    if (isset($_POST['delete_result'])) {

            $date = $_POST["today_date"];
            $event = $_POST["event"];
            $rs = mysqli_query($con, "delete from economic_data where  event = '$event' and date = '$date'  ");
            $rs = mysqli_query($con_server, "delete from economic_data where event = '$event' and date = '$date'  ");
        }
        if (isset($_POST['add_result'])) {

            $date = $_POST["today_date"];
            $event = $_POST["event"];
             $rs = mysqli_query($con, "INSERT INTO `economic_data`  VALUES (Default,'$event','','$date','00:00:00','','','') ON DUPLICATE KEY UPDATE time = '00:00:00'");
            $rs = mysqli_query($con_server, "INSERT INTO `economic_data`  VALUES (Default,'$event','','$date','00:00:00','','','') ON DUPLICATE KEY UPDATE time = '00:00:00'");
                                                                                                  
            
            
        }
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
         
     
   .panel-body  li{
         margin-bottom: 2%;
     }
      .form-group{
        margin:1px;
    
    }
    .btn-lg{
        padding-left: 2px;
        font-weight: normal;
        font-size: 15px;
    }
    h3{
        margin-top: 0;
    }
    .form-horizontal{
       text-align: left;
    }
    
        
              input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
  -webkit-appearance: none; 
  margin: 0; 
}
input[type=number] {
    -moz-appearance:textfield;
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
           
             <?php  include("./ADMIN/Left_admin_tab.php"); ?>
            
               
<div class="col-lg-8 col-md-8 col-sm-8 text-center "> 
    <div class="row title_all text-center " >
           Upload data  
               
            </div>
           
             

    
      
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-4">
             
                  <form class="form-horizontal" action="" method="post" >
                  <div class="title_all text-center " >
           Upload fii/dii data 
               
            </div>
              <div class="form-group ">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Date :-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
                  <input type="text" name="today_date" class="form-control" id="today_date" style=" color:#000000" value="<?php echo $date_today;?>" >
              </div>
            </div>
                
           <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="fii">FII Net Purchases/Sales:-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="fii_data" id="fii_data" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div> 
                
               <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">DII Net Purchases/Sales:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="dii_data" id="dii_data" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div> 
                
            
                
                <div class="form-group">
                    <label class="col-md-5 btn-lg" ></label>
              <div class="col-md-3 text-center">
                  <button type="submit" name="enter" value="Insert Data" class="btn BlissColor" >Insert Data</button>
              </div>
            </div>
        
              </form>
                  <form class="form-horizontal" action="" method="post" >
                 
              <div class="form-group ">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Date :-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
                  <input type="text" name="today_date" class="form-control" id="today_date" style=" color:#000000" value="<?php echo $date_today;?>" >
                 
              </div>
            </div>
                
                
                <div class="form-group">
                    <label class="col-md-5 btn-lg" ></label>
              <div class="col-md-6 text-center">
                  <button type="submit" name="delete_fii" value="Delete Data" class="btn BlissColor" >Delete Data</button>
                  <br>
                
              </div>
            </div>
          
              </form>
                  <span> To delete date more than one use <br>   "YYYY-MM-DD / YYYY-MM-DD" format </span>
            </div>
            
             <div class="col-lg-4 col-md-4 col-sm-4">
             
                  <form class="form-horizontal" action="" method="post" >
                  <div class="title_all text-center " >
           Upload cboe vix data 
               
            </div>
              <div class="form-group ">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Date :-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
                <input type="text" name="cboe_today_date" class="form-control" id="cboe_today_date" style=" color:#000000" value="<?php echo $date_today;?>">
              </div>
            </div>
                
           <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="fii">Open:-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="cboe_open" id="cboe_open" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div> 
                
               <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">High:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="cboe_high" id="cboe_high" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div> 
                 <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">Low:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="cboe_low" id="cboe_low" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div>  
              <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">Close:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="cboe_close" id="cboe_close" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div> 
                
                <div class="form-group">
                    <label class="col-md-5 btn-lg" ></label>
              <div class="col-md-3 text-center">
                  <button type="submit" name="cboe_enter" value="Insert Data" class="btn BlissColor" >Insert Data</button>
              </div>
            </div>
          
              </form>
                   <form class="form-horizontal" action="" method="post" >
                 
              <div class="form-group ">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Date :-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
                  <input type="text" name="today_date" class="form-control" id="today_date" style=" color:#000000" value="<?php echo $date_today;?>" >
              </div>
            </div>
                
                
                <div class="form-group">
                    <label class="col-md-5 btn-lg" ></label>
              <div class="col-md-3 text-center">
                  <button type="submit" name="delete_cboe" value="Delete Data" class="btn BlissColor" >Delete Data</button>
              </div>
            </div>
          
              </form>
            </div>
             <div class="col-lg-4 col-md-4 col-sm-4">
             
                  <form class="form-horizontal" action="" method="post" >
                  <div class="title_all text-center " >
                    Upload india vix  and nifty data 
               
            </div>
              <div class="form-group ">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Date :-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
                <input type="text" name="india_vix_date" class="form-control" id="today_date" style=" color:#000000" value="<?php echo $date_today; ?>" >
              </div>
            </div>
                
<!--           <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="fii">Open:-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="indiavix_open" id="indiavix_open" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div> -->
                
<!--               <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">High:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="indiavix_high" id="indiavix_high" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div> -->
<!--                 <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">Low:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="indiavix_low" id="indiavix_low" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div>  -->
              <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">India Vix Close:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="indiavix_close" id="indiavix_cliose" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div> 
                
             
             <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">India Vix Previous Close:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="indiavix_p_close" id="indiavix_p_close" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div>  
<!--              <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">Change:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="indiavix_chage" id="indiavix_change" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div> -->
<!--              <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">% Change:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="indiavix_p_change" id="indiavix_p_change" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div>  
                       <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="fii">NSE Open:-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="nse_open" id="nse_open" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div> 
                
               <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">NSE High:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="nse_high" id="nse_high" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div> 
                 <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">NSE Low:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="nse_low" id="nse_low" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div>  -->
              <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">Nifty Close:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="nse_close" id="nse_close" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div> 
                
             
             <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">Nifty Previous Close:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="nse_p_close" id="nse_p_close" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div>  
<!--               <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">NSE Volume:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="nse_volume" id="nse_volume" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div>
               <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">NSE adj Close:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="nse_aj_close" id="nse_aj_close" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div>  
              <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">NSE Change:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="nse_change" id="nse_change" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div> 
              <div class="form-group">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="dii">NSE % Change:-</label>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <input type="text" name="nse_p_change" id="nse_p_change" class="form-control" style="color:#000000" value="" autofocus>
              </div>
            </div>  -->
                <div class="form-group">
                    <label class="col-md-5 btn-lg" ></label>
              <div class="col-md-3 text-center">
                  <button type="submit" name="nse_insert" value="Insert Data" class="btn BlissColor" >Insert Data</button>
              </div>
            </div>
              </form>
                   <form class="form-horizontal" action="" method="post" >
                 
              <div class="form-group ">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Date :-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
                  <input type="text" name="today_date" class="form-control" id="today_date" style=" color:#000000" value="<?php echo $date_today;?>" >
              </div>
            </div>
                
                
                <div class="form-group">
                    <label class="col-md-5 btn-lg" ></label>
              <div class="col-md-3 text-center">
                  <button type="submit" name="delete_indiavix" value="Delete Data" class="btn BlissColor" >Delete Data</button>
              </div>
            </div>
          
              </form>
            </div>
            <div class="col-lg-5">
                 <div class="title_all text-center " >
           Upload economic data 
               
            </div>
    <form class="form-horizontal" action="" method="post" >
        <div class="form-group ">
            <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="Script">Script :-</label>
            <div class="col-lg-6 col-md-6 col-sm-6">
               
                 <select name="event" class="form-control control_color_1 selectpicker " Placeholder="Company Code"  id="event" value="">
                                        <option placeholder="Search Event" value = ""> Select Event</option>  
                                        <?php
                                         $sql_all_companies = "SELECT DISTINCT event FROM `economic_data`";
                                                $result_all_companies = mysqli_query($con, $sql_all_companies);
                                                //$all_company = mysqli_fetch_array($result_companies);
                                                while ($row = mysqli_fetch_array($result_all_companies)) {

                                                               echo "<option data-tokens='".$row['event']."'>".$row['event']."</option>";
                                                            }
                                        
                                        ?>
                                           
                                          
                                          </select>
            </div>
        </div>
        <div class="form-group ">
            <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Date :-</label>
            <div class="col-lg-6 col-md-6 col-sm-6">
                <input type="text" name="today_date" class="form-control" Placeholder="YYYY-MM-DD" id="today_date" style=" color:#000000" value="" >
            </div>
        </div>


        <div class="form-group">
            <label class="col-md-12 btn-lg" ></label>
            <div class="col-md-5 text-center">
                <button type="submit" name="delete_result" value="Delete Data" class="btn BlissColor" >Delete Data</button>
            </div>
             <div class="col-md-5 text-center">
                <button type="submit" name="add_result" value="Add Data" class="btn BlissColor" >Add Data</button>
            </div>
        </div>

    </form>
</div>
        </div>
   <!-- <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-4">
            <form class="form-horizontal" action="" method="post" >
                <div class="title_all text-center " >
           Upload News Ticker data 
               
            </div>
                 <div class="form-group ">
                       <input type="hidden" name="date1" value="<?php echo date('d-M-Y').' '.date('h:i a').' IST';?>">
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Losers (<-5%):-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
                <input type="text" name="lcircuit" placeholder="Losers (-5%)" class="form-control" id="lcircuit" style=" color:#000000"  value="<?php echo $lowercircuit;?>">
              </div>
            </div>
                <div class="form-group ">
                      
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Gainers(>+5%):-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
                <input type="text"  name="ucircuit" placeholder="Gainers(+5%):"  class="form-control" id="ucircuit" style=" color:#000000"  value="<?php echo $uppercircuit;?>">
              </div>
            </div>
                 <div class="form-group ">
                      
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">52 WEEK LOW:-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
                <input type="text"  name="weeklow" placeholder="Enter 52 Week Low Value"  class="form-control" id="weeklow" style=" color:#000000"  value="<?php echo $wklow1;?>">
              </div>
            </div>
                 <div class="form-group ">
                      
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">52 WEEK HIGH:-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
                <input type="text"  name="weekhigh" placeholder="Enter 52 Week High Value" class="form-control" id="weekhigh" style=" color:#000000"  value="<?php echo $wkhigh1;?>">
              </div>
            </div>
                  <div class="form-group ">
                      
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Life Time Low:-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
                <input type="text"  name="lifetimelow" placeholder="Enter life time low Value" class="form-control" id="lifetimelow" style=" color:#000000"  value="<?php echo $lifetimelow;?>">
              </div>
            </div>
                  <div class="form-group ">
                      
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Life Time High:-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
                <input type="text"  name="lifetimehigh" placeholder="Enter life time high Value" class="form-control" id="lifetimehigh" style=" color:#000000"  value="<?php echo $lifetimehigh;?>">
              </div>
            </div>
                  <div class="form-group ">
                      
              <label class="col-lg-5 col-md-5 col-sm-5 btn-lg" for="today_date">Security in Ban Period:-</label>
              <div class="col-lg-6 col-md-6 col-sm-6">
                <input type="text"  name="securityban" placeholder="Enter security in ban period" class="form-control" id="securityban" style=" color:#000000"  value="<?php echo $securityban;?>">
              </div>
            </div>
                 <div class="form-group">
                    <label class="col-md-5 btn-lg" ></label>
              <div class="col-md-3 text-center">
                  <button type="submit" name="news_insert" value="Insert Data" class="btn BlissColor" >Insert Data</button>
              </div>
            </div>
            </form>
        </div>
        
    </div>-->
        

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
  
         }
        } else {
            echo "Contact Administration";
        }

        include("html/footer.html");    
?>
    </body>
</html>



