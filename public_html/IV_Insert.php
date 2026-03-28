<!doctype html>
<?php
//error_reporting(0);
include("header.php");
include("./db_connect_vol.php");
?>
 <html>
  <head>
    <title> BlissQuants - Delta Hedging | Fund Management </title>
    <link href="css/BlissVol.css" rel="stylesheet">    
    <script src="js/jquery-ui.js"></script>    
      <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
               
		<script type="text/javascript" language="javascript" src="js/jquery.js"></script>
                   <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>
     
        <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">    
    <script src="js/dateformat.js"></script>
   
     <style>
       .table{
             text-align: left;
         }
          .table-bordered{
             border:1px solid transparent;
         }
         .table-bordered > thead > tr > th{
    border:1px solid black;
}
table.table-bordered > tbody > tr > td{
    border:1px solid black;
}
   /*css resolution setting*/
        @media (min-width: 800px) and (max-width: 1100px) 
        {                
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
                 .navbar-nav > li
                 {        
                    background-color: #474545;
                    font-family: bold;
                    margin-left: 0.25%;
                    font-size: 12px;
                 }
                .footer1
                {    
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
   
     </style>  
  </head>
    <body  onload="range_sel('week');">   <!-- by default load 1 day data -->  
      <div class="row wrap">    
      <div id="chartdiv_vol"></div>
      
           
             <div class="col-lg-2 col-md-2 col-sm-2">
           <div class="navbar-header">
                        <button type="button" class="navbar-toggle  btn-lg" data-toggle="collapse" data-target=".bliss-data-menu">
                            <span class="title_all">Data-Menu</span><span class="glyphicon glyphicon-th"></span>
                        </button>
                    </div> 
           <div class="bliss-data-menu">
             
                <ul class="nav nav-stacked nav-pills">                  
                    <li><a  href="BlissIVHighLow.php" class="active">Implied Volatality</a></li> 
                    <li><a href="get_collar.php">Live Strategy</a></li>
                    <li><a  href="Bliss_Daily_Data_Display.php">Daily M2M</a></li>
                    <li><a href="Imbalance_vol_spread.php" >Extra</a></li>
                </ul>  

           </div>
      </div>
            
               
<div class="col-lg-9 col-md-9 col-sm-9 text-center "> 
    
             <span  class="small_font pull-right" id="last_update" style="color:white"></span>
                
             <ul class="nav nav-tabs">
                  
                  <li class="active" > <a href="Blissvegagame.php" > Beta </a></li>
            </ul>
                     <div >
            
			<table id="vol-table" class=" table table-striped text-center table-bordered" >
					<thead>
						<tr>
							<th class="col-lg-2">Stock</th>
                                                        <th class="col-lg-2">Sector</th>
                                                        <th class="col-lg-2">Daily change</th>
							<th class="col-lg-2">Nifty Beta</th>
							
							<th class="col-lg-2">Duration</th>
                                                      
							
						




            
<?php
date_default_timezone_set('Asia/Kolkata');
$curr_time = date("H:i:sa");
$total_data = 0;
 $quarter_num = array(01,04,07,10);//start month of quarter
$curr_month = date('m');;//current month
$firstmonth_quarter = closestnumber($curr_month,$quarter_num);//get nearest less number in array
$start_date =  "2017-".$firstmonth_quarter."-01";
$firstmonth_pre_quarter = closestnumber($firstmonth_quarter - 1,$quarter_num);
$pre_start_date =  "2017-".$firstmonth_pre_quarter."-01";
$pre_end_date =  "2017-".$firstmonth_quarter."-01";
$today = date('Y-M-D');;
 $con_bliss=mysqli_connect("192.168.119.24","root","","bliss");
 $con_historical=mysqli_connect("192.168.119.24","root","","bliss_historical");
$sql = "SELECT * FROM `companies` order by c_name ASC";    
            
$result_nifty = mysqli_query($con,"SELECT date,time FROM `vol_nifty` order by entry_number DESC limit 1");
                    $n_row_nifty =mysqli_num_rows($result_nifty);
                    if($n_row_nifty >0)
                    {
                        while($row=mysqli_fetch_row($result_nifty))
                        {
                            if($row != null)
                            {  
                               $last_date_nifty =  $row[0]." ".date("g:i a", strtotime("$row[1]"));                //take last date of updation assuming that vol_acc table is updating properly
                               $last_date1_nifty =  $row[0];
                          // $last_time_12h = ;
                               /*  $datetime = $row[0]." ".$row[1];       //taking last date and time to variable
                               $last_time=$row[1];*/
                               //echo $datetime;
                            }
                        }
                    }


            $result_scrip=mysqli_query($con,$sql);
            $n_scrip=mysqli_num_rows($result_scrip);
                if($n_scrip>0)
                  {
                    while($row_scrip=mysqli_fetch_row($result_scrip))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row_scrip != null)
                        {//echo serialize($row);
                            $name = $row_scrip[1];
                           $d_name = $row_scrip[2];
                           $sector = $row_scrip[4];
                           $market_cap = $row_scrip[5];
                    $table_name = strtolower("vol_".$name);
                     $table_name = rtrim($table_name);
 $table_name = ltrim($table_name);
                    /*get vol from bliss_vol database*/
                     
                    $sql = "select date,time,spot,ATM_vol,a.mx,a.mn from `$table_name`,(select MAX(spot) as mx,MIN(NULLIF(spot, 0)) as mn from `$table_name` where date = '$last_date1_nifty' )a where date = '$last_date1_nifty' order by entry_number DESC limit 1";                                     //FETCHING ALL company namre from db
// $sql = "SELECT a.date,a.time,a.spot,AVG(a.ATM_vol) FROM (select date,time,spot,ATM_vol from `vol_axisbank` Group by date DESC LIMIT 1,5) a";
                    $result=mysqli_query($con,$sql);
                    $n=mysqli_num_rows($result);
                    /*if there is no search value in highlow_vol table then search in bliss_vol database*/      
                        if($n > 0 )
                        {
                            while($row=mysqli_fetch_row($result))                                     //inserting all fetch value to array
                            {
                                if($row != null)
                                {/*insert high data in array*/
                                        $array_all_m[$total_data][0] = $name; //script name
                                        $array_all_m[$total_data][1] = $sector; //script name
                                        $last_date = $row[0];
                                        $array_all_m[$total_data][2] = '';;  
                                        if($row[3])
                                        $array_all_m[$total_data][3] = $row[3];  //high
                                        else {
                                           $array_all_m[$total_data][3] = ""; 
                                        }
                                       // $total_data = $total_data + 1;
                                }
                            }
                        }/*retrieve low data only when search is empty*/
                if(!isset($array_all_m[$total_data][3]))
                {
                $array_all_m[$total_data][3] = ""; 
                }
                      /*Select curr.mx, curr.mn, pre.mx, pre.mn, lasts.mx,lasts.mn from (SELECT MAX(high) as mx,MIN(low) as mn FROM `acc` WHERE date between '2017-11-01' and '2017-11-21') curr,(SELECT MAX(high) as mx,MIN(low) as mn FROM `acc` WHERE date between '2017-10-01' and '2017-10-31') pre,(SELECT MAX(high) as mx,MIN(low) as mn FROM `acc` WHERE date between '2017-09-01' and '2017-09-31') lasts*/   
                        
                     $sql_Quarter = "SELECT AVG(ATM_vol),MAX(ATM_vol),MIN(ATM_vol),MAX(spot),MIN(NULLIF(spot, 0)) FROM `$table_name` WHERE date > '$start_date' and date < '$today'";
                    
                    $result_quarter=mysqli_query($con,$sql_Quarter);
                    $n=mysqli_num_rows($result_quarter);
                    /*if there is no search value in highlow_vol table then search in bliss_vol database*/      
                        if($n > 0 )
                        {
                            while($row=mysqli_fetch_row($result_quarter))                                     //inserting all fetch value to array
                            {
                                if($row != null)
                                {/*insert high data in array*/
                                       
                                        $array_all_m[$total_data][4] = ROUND($row[0],1);  //high
                                          $array_all_m[$total_data][5] = ROUND($row[2],1)." - ".ROUND($row[1],1);  //high
                                  
                                    
                                }
                            }
                        }/*retrieve low data only when search is empty*/
                         $sql_pre_Quarter = "SELECT AVG(ATM_vol),MAX(spot),MIN(NULLIF(spot, 0)) FROM `$table_name` WHERE date > '$pre_start_date' and date < '$pre_end_date'";
                    
                    $result_pre_quarter=mysqli_query($con,$sql_pre_Quarter);
                    $n=mysqli_num_rows($result_pre_quarter);
                    /*if there is no search value in highlow_vol table then search in bliss_vol database*/      
                        if($n > 0 )
                        {
                            while($row=mysqli_fetch_row($result_pre_quarter))                                     //inserting all fetch value to array
                            {
                                if($row != null)
                                {/*insert high data in array*/
                                       
                                        $array_all_m[$total_data][6] = ROUND($row[0],1);  //high
                                       //   $array_all_m[$total_data][5] = ROUND($row[2],1)." / ".ROUND($row[1],1);  //high
                                   
                                 
                                }
                            }
                        }/*retrieve low data only when search is empty*/
                         $sql_all_avg = "SELECT AVG(ATM_vol) FROM `$table_name`";
                    
                    $result_all_avg=mysqli_query($con,$sql_all_avg);
                    $n=mysqli_num_rows($result_all_avg);
                    /*if there is no search value in highlow_vol table then search in bliss_vol database*/      
                        if($n > 0 )
                        {
                            while($row=mysqli_fetch_row($result_all_avg))                                     //inserting all fetch value to array
                            {
                                if($row != null)
                                {/*insert high data in array*/
                                       
                                        $array_all_m[$total_data][7] = ROUND($row[0],1);  //high
                                        
                                    
                                }
                            }
                        }/*retrieve low data only when search is empty*/
                        $sql_close = "SELECT Previous_Close,beta FROM `beta` where to_date = (select to_date from `beta` order by id desc limit 1) and name = '$name' order by sector ASC";    
            
            $result_close=mysqli_query($con_bliss,$sql_close);
            $n_close=mysqli_num_rows($result_close);
                if($n_close>0)
                  {
                    while($row=mysqli_fetch_row($result_close))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row != null)
                        {//echo serialize($row);
                              $array_all_m[$total_data][8] = $row[0];;     //last vol  
                          $array_all_m[$total_data][11] = $row[1];;     //last vol  
                                
                        }
                    }
                  }
                  $today = date('Y-m-d');;
                  $today = date('Y-m-d', strtotime('-1 days', strtotime($today)));;
                  $days_ago = date('Y-m', strtotime('-2 month', strtotime($today)));;
                  
$last_month_first = $days_ago."-01";
$last_month_last = $days_ago."-31";
$days_ago = date('Y-m', strtotime('-1 month', strtotime($today)));;
$pre_month_first = $days_ago."-01";
$pre_month_last = $days_ago."-31";

$this_month_first = date('Y-m', strtotime('0 days', strtotime($today)))."-01";;


echo $name." ".$this_month_first." ".$today." ".$days_ago." ".$pre_month_first." ".$pre_month_last." ".$last_month_first." ".$last_month_last."<br>";
                  /* $sql_movement = "Select curr.mx, curr.mn, pre.mx, pre.mn, lasts.mx,lasts.mn from (SELECT MAX(high) as mx,MIN(low) as mn FROM `$name` WHERE date between '2017-11-01' and '2017-11-21') curr,(SELECT MAX(high) as mx,MIN(low) as mn FROM `$name` "
                           . "WHERE date between '2017-10-01' and '2017-10-31') pre,(SELECT MAX(high) as mx,MIN(low) as mn FROM `$name` WHERE date between '2017-09-01' and '2017-09-31') lasts"; */
                   $sql_movement = "Select AVG(curr.mn),AVG(pre.mn),AVG(lasts.mn) from (SELECT ((high-low)*100/low) as mn FROM `$name` WHERE date between '$this_month_first' and '$today') curr,(SELECT ((high-low)*100/low) as mn FROM `$name` "
                           . "WHERE date between '$pre_month_first' and '$pre_month_last') pre,(SELECT ((high-low)*100/low) as mn FROM `$name` WHERE date between '$last_month_first' and '$last_month_last') lasts"; 
            
            $result_movement=mysqli_query($con_historical,$sql_movement);
            $n_movement=mysqli_num_rows($result_movement);
                if($n_movement>0)
                  {
                    while($row=mysqli_fetch_row($result_movement))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row != null)
                        {//echo serialize($row);
                              $last_mov = Round($row[2] ,1);      
                               $pre_q_mov = Round($row[1] ,1);
                                 $this_q_mov =Round($row[0] ,1);
                        }
                    }
                  }
                  
                    $array_all_m[$total_data][9] = ABS($this_q_mov)." - ".ABS($pre_q_mov)." - ".ABS($last_mov);
                $sql_avg_vol = "SELECT All_Avg_vol_reference,date FROM `iv` WHERE name = '$name' order by id desc limit 1";
                  $result_avg_vol=mysqli_query($con_bliss,$sql_avg_vol);
            $n_avg_vol=mysqli_num_rows($result_avg_vol);
                if($n_avg_vol>0)
                  {
                    while($row=mysqli_fetch_row($result_avg_vol))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row != null)
                        {//echo serialize($row);
                            if($last_date == $row[1])
                            {
                              $array_all_m[$total_data][10] =Round($row[0] ,1);;     //last vol 
                            }
                          else {
                              $array_all_m[$total_data][10] =Round((($row[0] + $array_all_m[$total_data][3]) / 2),1);;     //last vol 
                          }
                          
                                
                        }
                    }
                  }
                $sql_result = "SELECT date FROM `earning2` WHERE name = '$name' and date < '$last_date1_nifty' order by date desc limit 1";
                 $result_result=mysqli_query($con_bliss,$sql_result);
            $n_result=mysqli_num_rows($result_result);
                if($n_result>0)
                  {
                    while($row=mysqli_fetch_row($result_result))                                     //inserting all fetch value to array
                    {  // echo "hello";
                        if($row != null)
                        {//echo serialize($row);
                              $result_date = $row[0];     //last vol  
                          
                                $days_ago = date('Y-m-d', strtotime('-3 days', strtotime($result_date)));;
                                 $days_later = date('Y-m-d', strtotime('+3 days', strtotime($result_date)));;
                                  $sql_result_vol = "SELECT AVG(ATM_vol),MAX(ATM_vol),MIN(NULLIF(ATM_vol, 0)) FROM `$table_name` WHERE date > '$days_ago' and date < '$days_later'";
                    
                                    $result_result_vol=mysqli_query($con,$sql_result_vol);
                                    $n_result_vol=mysqli_num_rows($result_result_vol);
                                    /*if there is no search value in highlow_vol table then search in bliss_vol database*/      
                                        if($n_result_vol > 0 )
                                        {
                                            while($row=mysqli_fetch_row($result_result_vol))                                     //inserting all fetch value to array
                                            {
                                                if($row != null)
                                                {

                                                        $array_all_m[$total_data][12] = ROUND($row[2],1)." - ".ROUND($row[1],1);  //high
                                                        //   $array_all_m[$total_data][5] = ROUND($row[2],1)." / ".ROUND($row[1],1);  //high
                                                       // $pre_q_mov = Round($row[3] - $row[4],1);

                                                }
                                            }
                                        }/*retrieve low data only when search is empty*/
                                 
                        }
                    }
                  }
                 if(isset($array_all_m[$total_data][0]))
                {
                 $name_in = $array_all_m[$total_data][0];
                }
                Else{
                     $name_in = $name; 
                }
                 if(isset($array_all_m[$total_data][1]))
                {
                    $sector_in = $array_all_m[$total_data][1];
                }
                elsE{
                    $sector_in = $sector;
                }
                 if(isset($array_all_m[$total_data][11]))
                {
                $beta = $array_all_m[$total_data][11];
                }
                 if(isset($array_all_m[$total_data][9]))
                {
                $daily_mov = $array_all_m[$total_data][9];
                }
                 if(isset($array_all_m[$total_data][3]))
                {
                $yes_in = $array_all_m[$total_data][3];
                }
                 if(isset($array_all_m[$total_data][4]))
                {
                $q_avg_in = $array_all_m[$total_data][4];
                }
                 if(isset($array_all_m[$total_data][5]))
                {
                $q_max_in = $array_all_m[$total_data][5];
                }
                 if(isset($array_all_m[$total_data][6]))
                {
                $pre_avg_in = $array_all_m[$total_data][6];
                }
                 if(isset($array_all_m[$total_data][7]))
                {
                $all_avg_in = $array_all_m[$total_data][7];
                }
                 if(isset($array_all_m[$total_data][8]))
                {
                $pclose_in = $array_all_m[$total_data][8];
                }
                 if(isset($array_all_m[$total_data][10]))
                {
                $avg_vol = $array_all_m[$total_data][10];
                }
                 if(isset($array_all_m[$total_data][12]))
                {
                $result_vol = $array_all_m[$total_data][12];
                }
             
              
                if(!isset($beta))
               {
                    $beta = "";
               }
                if(!isset($daily_mov))
               {
                     $daily_mov = "";
               }
                if(!isset($yes_in))
               {
                    $yes_in = "";
               }
                if(!isset($q_avg_in))
               {
                    $q_avg_in = "";
               }
               if(!isset($q_max_in))
               {
                    $q_max_in = "";
               }
                if(!isset($pre_avg_in))
               {
                    $pre_avg_in = "";
               }
                if(!isset($all_avg_in) )
               {
                     $all_avg_in = "";
               }
                if(!isset($pclose_in))
               {
                      $pclose_in = "";
               }
                if(!isset($avg_vol))
               {
                      $avg_vol = "";
               }
                if(!isset($result_vol))
               {
                     $result_vol = "";
               }
                    
               
                
               if(isset($array_all_m[$total_data][0]))
               {
                   
               }
                
               
                
               
              
              
               
             
                //if(isset($array_all_m[$total_data][0]))
               // {
                  $rs =  mysqli_query($con_bliss,"INSERT INTO `IV` VALUES (DEFAULT,'$name_in','$sector_in','$beta','$daily_mov','$yes_in','$q_avg_in','$q_max_in','$result_vol','$pre_avg_in','$avg_vol','$all_avg_in','$pclose_in','$last_date','$result_date','$curr_time','$market_cap')");
                $total_data = $total_data + 1;
                //}
                }
            }
          }
             echo json_encode(array("a" => $array_all_m));  //json code to encrypt
                  function closestnumber($number, $candidates) {
    $last = null;
    foreach ($candidates as $cand) {
        if ($cand < $number) {
            $last = $cand;
        } else if ($cand == $number) {
            return $number;
        } else if ($cand > $number) {
            return $last;
        }
    }
    return $last;
}
       
?>
            </tr>
        </thead>
    </table>
</div>
         
           
       
</div>
      <br><br>
            
 
        </div>
       <?php
include("html/footer.html");    
?>
    </body>
</html>