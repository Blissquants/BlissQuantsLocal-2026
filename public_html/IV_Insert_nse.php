<!doctype html>
<?php
//error_reporting(0);
require_once("header.php");
require_once("db_connect.php");
require_once("db_connect_server.php");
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
                                //$curr_time = date("H:i:sa");
                                $curr_time = "09:15:00";
                                $total_data = 0;
                                $quarter_num = array(01, 04, 07, 10); //start month of quarter
                                $curr_month = date('m');
                                ; //current month
                                /*  $firstmonth_quarter = closestnumber($curr_month, $quarter_num); //get nearest less number in array
                                  $start_date = "2017-10-01";
                                  $firstmonth_pre_quarter = closestnumber($firstmonth_quarter - 1, $quarter_num);
                                  $pre_start_date = "2017-07-01";
                                  $pre_end_date = "2017-10-01";
                                  $today = date('Y-M-D'); */
                                ;
                                $today = date('Y-m-d');
                                //$today = "2018-04-13";
                                $yesterday = date('Y-m-d', strtotime('-1 days', strtotime($today)));
                                $date_pre = date('Y-m-d', strtotime('-3 months', strtotime($today)));
                                $date_last = date('Y-m-d', strtotime('-6 months', strtotime($today)));

                                function quarter_detail($date_for_detail) {
                                    //$date_for_detail = "2018-03-13";
                                    $quarter_num = array(01, 04, 07, 10); //start month of quarter
                                    $curr_month = date('m', strtotime($date_for_detail));
                                    $firstmonth_quarter = closestnumber($curr_month, $quarter_num); //get nearest less number in array
                                    $year = date('Y', strtotime($date_for_detail));
//if ($firstmonth_quarter != 01) {


                                    $pre_start_date = $year . "-" . ($firstmonth_quarter) . "-01";

                                    $pre_end_date = $year . "-" . ($firstmonth_quarter + 2) . "-30";
                                    $firstmonth = substr(date('F', strtotime($pre_start_date)), 0, 3);
                                    $secondmonth = substr(date('F', strtotime('+1 month', strtotime($pre_start_date))), 0, 3);
                                    $thirdmonth = substr(date('F', strtotime('+2 month', strtotime($pre_start_date))), 0, 3);

                                    /* } else {
                                      $year = $year - 1;
                                      $pre_start_date = $year . "-10-01";
                                      $firstmonth = substr(date('F', strtotime($pre_start_date)),0,1);
                                      $secondmonth = substr(date('F', strtotime('+1 month', strtotime($pre_start_date))),0,1);
                                      $thirdmonth = substr(date('F', strtotime('+2 month', strtotime($pre_start_date))),0,1);
                                      $pre_end_date =  $year . "-12-30";
                                      } */

                                    $quarter = $firstmonth . "-" . $secondmonth . "-" . $thirdmonth;
                                    $quarter_detail = array("start_date" => $pre_start_date, "last_date" => $pre_end_date, "quarter" => $quarter, "year" => $year);
                                    return $quarter_detail;
                                }

                                $quarter = quarter_detail($today);
//echo serialize($quarter);
                                $quarter_pre = quarter_detail($date_pre);
                                $quarter_last = quarter_detail($date_last);


                                /* $con = mysqli_connect("192.168.119.24", "root", "", "bliss_vol");
                                  $con = mysqli_connect("192.168.119.24", "root", "", "bliss");
                                  $con_historical = mysqli_connect("192.168.119.24", "root", "", "bliss_historical");
                                  $con_future = mysqli_connect("192.168.119.24", "root", "", "bliss_future"); */

                                //     echo $pre_end_date . " " . $pre_start_date;
                                $result_nifty = mysqli_query($con, "SELECT date,time FROM `vol_nifty` order by entry_number DESC limit 1");
                                $n_row_nifty = mysqli_num_rows($result_nifty);
                                if ($n_row_nifty > 0) {
                                    while ($row = mysqli_fetch_row($result_nifty)) {
                                        if ($row != null) {
                                            // $last_date_nifty = $row[0] . " " . date("g:i a", strtotime("$row[1]"));                //take last date of updation assuming that vol_acc table is updating properly
                                            $last_date1_nifty = $row[0];
                                            // $last_time_12h = ;
                                            /*  $datetime = $row[0]." ".$row[1];       //taking last date and time to variable
                                              $last_time=$row[1]; */
                                            //echo $datetime;
                                        }
                                    }
                                }

                                $result_nifty = mysqli_query($con, "SELECT date,time FROM `iv` order by id DESC limit 1");
                                $n_row_nifty = mysqli_num_rows($result_nifty);
                                if ($n_row_nifty > 0) {
                                    while ($row = mysqli_fetch_row($result_nifty)) {
                                        if ($row != null) {
                                            $last_date1_iv = $row[0];
                                        }
                                    }
                                } else {
                                    $last_date1_iv = 0;
                                }
                                $result_nse_nifty = mysqli_query($con, "SELECT date,time FROM `nse_vol_nifty` order by entry_number DESC limit 1");
                                $n_row_nse_nifty = mysqli_num_rows($result_nse_nifty);
                                if ($n_row_nse_nifty > 0) {
                                    while ($row = mysqli_fetch_row($result_nse_nifty)) {
                                        if ($row != null) {
                                            // $last_date_nifty = $row[0] . " " . date("g:i a", strtotime("$row[1]"));                //take last date of updation assuming that vol_acc table is updating properly
                                            $last_date1_nse_nifty = $row[0];
                                        }
                                    }
                                }
                                if ($last_date1_nse_nifty != $last_date1_iv) {


                                    $sql = "SELECT * FROM `companies` order by c_name ASC";
                                    $result_scrip = mysqli_query($con, $sql);
                                    $n_scrip = mysqli_num_rows($result_scrip);
                                    if ($n_scrip > 0) {
                                        while ($row_scrip = mysqli_fetch_row($result_scrip)) {                                     //inserting all fetch value to array  // echo "hello";
                                            if ($row_scrip != null) {//echo serialize($row);
                                                $name = ltrim(rtrim($row_scrip[0]));
                                                $d_name = $row_scrip[1];
                                                $sector = $row_scrip[3];
                                                $market_cap = $row_scrip[4];
                                                $nifty_f = $row_scrip[5];
                                                $search = rtrim(ltrim(strtolower($name)));
                                                $table_name = "vol_" . $search;
                                                $table_name_nse = "nse_vol_" . $search;
                                                $table_name_fut = "fut_" . $search;
                                                /* Name, Sector, last vol */

                                                $sql = "select date,time,spot,ATM_vol from `$table_name` where date = '$last_date1_nifty' order by entry_number DESC limit 1";                                     //FETCHING ALL company namre from db
                                                $result = mysqli_query($con, $sql);
                                                $n = mysqli_num_rows($result);
                                                /* if there is no search value in highlow_vol table then search in bliss_vol database */
                                                if ($n > 0) {
                                                    while ($row = mysqli_fetch_row($result)) {                                     //inserting all fetch value to array
                                                        if ($row != null) {
                                                            $array_all_m[$total_data][0] = $name; //script name
                                                            $array_all_m[$total_data][1] = $sector; //sector name
                                                            $last_date = $row[0];
                                                            $array_all_m[$total_data][2] = '';
                                                            ;
                                                            if ($row[3])
                                                                $array_all_m[$total_data][3] = $row[3];  //ATM vol
                                                            else {
                                                                $array_all_m[$total_data][3] = "";
                                                            }
                                                        }
                                                    }
                                                }/* retrieve low data only when search is empty */
                                                if (!isset($array_all_m[$total_data][3])) {
                                                    $array_all_m[$total_data][3] = "";
                                                }

                                                $sql_Quarter = "SELECT AVG(ATM_vol),MAX(ATM_vol),MIN(ATM_vol),MAX(spot),MIN(NULLIF(spot, 0)) FROM `$table_name_nse` WHERE date >= '" . $quarter_pre['start_date'] . "' and date <= '" . $quarter_pre['last_date'] . "' and days_of_expire > 4";

                                                $result_quarter = mysqli_query($con, $sql_Quarter);
                                                $n = mysqli_num_rows($result_quarter);
                                                /* if there is no search value in highlow_vol table then search in bliss_vol database */
                                                if ($n > 0) {
                                                    while ($row = mysqli_fetch_row($result_quarter)) {                                     //inserting all fetch value to array
                                                        if ($row != null) {/* insert high data in array */
                                                             $array_all_m[$total_data][4] = ROUND($row[0], 1);  //high
                                                            //$array_all_m[$total_data][4] = ROUND($row[0], 1);  //high
                                                            if ($row[2] != 0 || $row[0] != 0 || $row[1] != 0) {
                                                                $array_all_m[$total_data][5] = ROUND($row[2], 1) . " - " . ROUND($row[0], 1) . " - " . ROUND($row[1], 1);  //high
                                                            } else {
                                                                $array_all_m[$total_data][5] = "-";
                                                                 $array_all_m[$total_data][4] = "-";
                                                            }
                                                        }
                                                    }
                                                }/* retrieve low data only when search is empty */

                                                $sql_Quarter = "SELECT AVG(ATM_vol),MAX(ATM_vol),MIN(ATM_vol),MAX(spot),MIN(NULLIF(spot, 0)) FROM `$table_name_nse` WHERE date >= '" . $quarter['start_date'] . "' and date <= '$today' and days_of_expire > 4";
                                                echo $quarter['start_date'];
                                                $result_quarter = mysqli_query($con, $sql_Quarter);
                                                $n = mysqli_num_rows($result_quarter);
                                                /* if there is no search value in highlow_vol table then search in bliss_vol database */
                                                if ($n > 0) {
                                                    while ($row = mysqli_fetch_row($result_quarter)) {                                     //inserting all fetch value to array
                                                        if ($row != null) {/* insert high data in array */

                                                           

                                                            if ($row[2] != 0 || $row[0] != 0 || $row[1] != 0) {
                                                                $array_all_m[$total_data][17] = ROUND($row[2], 1) . " - " . ROUND($row[0], 1) . " - " . ROUND($row[1], 1);  //high
                                                            } else {
                                                                $array_all_m[$total_data][17] = "-";
                                                               
                                                            }
                                                        }
                                                    }
                                                }/* retrieve low data only when search is empty */
                                                $sql_pre_Quarter = "SELECT AVG(ATM_vol),MAX(ATM_vol),MIN(ATM_vol) FROM `$table_name_nse` WHERE date >= '" . $quarter_last['start_date'] . "' and date <= '" . $quarter_last['last_date'] . "' and days_of_expire > 4";

                                                $result_pre_quarter = mysqli_query($con, $sql_pre_Quarter);
                                                $n = mysqli_num_rows($result_pre_quarter);
                                                /* if there is no search value in highlow_vol table then search in bliss_vol database */
                                                if ($n > 0) {
                                                    while ($row = mysqli_fetch_row($result_pre_quarter)) {                                     //inserting all fetch value to array
                                                        if ($row != null) {/* insert high data in array */


                                                            if ($row[2] != 0 || $row[0] != 0 || $row[1] != 0) {
                                                                $array_all_m[$total_data][6] = ROUND($row[2], 1) . " - " . ROUND($row[0], 1) . " - " . ROUND($row[1], 1);  //high
                                                            } else {
                                                                $array_all_m[$total_data][6] = "-";
                                                            }
                                                        }
                                                    }
                                                }/* retrieve low data only when search is empty */
                                                $sql_all_avg = "SELECT AVG(ATM_vol) FROM `$table_name_nse` WHERE YEAR(date) = '2018' and days_of_expire > 4";

                                                $result_all_avg = mysqli_query($con, $sql_all_avg);
                                                $n = mysqli_num_rows($result_all_avg);
                                                /* if there is no search value in highlow_vol table then search in bliss_vol database */
                                                if ($n > 0) {
                                                    while ($row = mysqli_fetch_row($result_all_avg)) {                                     //inserting all fetch value to array
                                                        if ($row != null) {/* insert high data in array */

                                                            //." - ".ROUND($row[0],1)." - ".ROUND($row[1],1);  //high
                                                            if ($row[0] != 0) {
                                                                $array_all_m[$total_data][7] = ROUND($row[0], 1);
                                                            } else {
                                                                $array_all_m[$total_data][6] = "-";
                                                            }
                                                        }
                                                    }
                                                }/* retrieve low data only when search is empty */
                                                $sql_close = "SELECT Close FROM `$table_name_fut`  order by date DESC Limit 1";

                                                $result_close = mysqli_query($con, $sql_close);
                                                $n_close = mysqli_num_rows($result_close);
                                                if ($n_close > 0) {
                                                    while ($row = mysqli_fetch_row($result_close)) {                                     //inserting all fetch value to array  // echo "hello";
                                                        if ($row != null) {//echo serialize($row);
                                                            $array_all_m[$total_data][8] = Round($row[0], 1);
                                                            ;     //last vol  
                                                        }
                                                    }
                                                }
                                                $sql_beta = "SELECT beta FROM `beta` where to_date = (select to_date from `beta` order by id desc limit 1) and name = '$name' order by sector ASC";

                                                $result_beta = mysqli_query($con, $sql_beta);
                                                $n_beta = mysqli_num_rows($result_beta);
                                                if ($n_beta > 0) {
                                                    while ($row = mysqli_fetch_row($result_beta)) {                                     //inserting all fetch value to array  // echo "hello";
                                                        if ($row != null) {//echo serialize($row);
                                                            $array_all_m[$total_data][11] = $row[0];
                                                            ;     //last vol  
                                                        }
                                                    }
                                                }
                                                $today = date('Y-m-d');
                                                ;

                                                $last_month_first = $quarter_pre['start_date'];
                                                $last_month_last = date('Y-m-d', strtotime('+1 month', strtotime($last_month_first)));
                                                ;

                                                $pre_month_first = $last_month_last;
                                                $pre_month_last = date('Y-m-d', strtotime('+1 month', strtotime($pre_month_first)));
                                                ;

                                                $this_month_first = $pre_month_last;

                                                $this_month_last = $quarter_pre['last_date'];
                                                ;

//echo $name." ".$this_month_first." ".$today." ".$days_ago." ".$pre_month_first." ".$pre_month_last." ".$last_month_first." ".$last_month_last."<br>";
                                                /* $sql_movement = "Select curr.mx, curr.mn, pre.mx, pre.mn, lasts.mx,lasts.mn from (SELECT MAX(high) as mx,MIN(low) as mn FROM `$name` WHERE date between '2017-11-01' and '2017-11-21') curr,(SELECT MAX(high) as mx,MIN(low) as mn FROM `$name` "
                                                  . "WHERE date between '2017-10-01' and '2017-10-31') pre,(SELECT MAX(high) as mx,MIN(low) as mn FROM `$name` WHERE date between '2017-09-01' and '2017-09-31') lasts"; */
                                                $sql_movement = "Select AVG(curr.mn),AVG(pre.mn),AVG(lasts.mn) from (SELECT ((high-low)*100/low) as mn FROM `$table_name_fut` WHERE date between '$this_month_first' and '$this_month_last') curr,(SELECT ((high-low)*100/low) as mn FROM `$table_name_fut` "
                                                        . "WHERE date between '$pre_month_first' and '$pre_month_last') pre,(SELECT ((high-low)*100/low) as mn FROM `$table_name_fut` WHERE date between '$last_month_first' and '$last_month_last') lasts";

                                                $result_movement = mysqli_query($con, $sql_movement);
                                                $n_movement = mysqli_num_rows($result_movement);
                                                if ($n_movement > 0) {
                                                    while ($row = mysqli_fetch_row($result_movement)) {                                     //inserting all fetch value to array  // echo "hello";
                                                        if ($row != null) {//echo serialize($row);
                                                            $last_mov = Round($row[2], 1);
                                                            $pre_q_mov = Round($row[1], 1);
                                                            $this_q_mov = Round($row[0], 1);
                                                        }
                                                    }
                                                }
                                                if ($last_mov != 0 || $pre_q_mov != 0 || $this_q_mov == 0) {
                                                    $array_all_m[$total_data][9] = ABS($last_mov) . " - " . ABS($pre_q_mov) . " - " . ABS($this_q_mov);
                                                } else {
                                                    $array_all_m[$total_data][9] = "-";
                                                }


                                                $last_month_first = $quarter['start_date'];
                                                $last_month_last = date('Y-m-d', strtotime('+1 month', strtotime($last_month_first)));
                                                ;

                                                $pre_month_first = $last_month_last;
                                                $pre_month_last = date('Y-m-d', strtotime('+1 month', strtotime($pre_month_first)));
                                                ;

                                                $this_month_first = $pre_month_last;

                                                $this_month_last = $quarter['last_date'];


                                                echo $name . " " . $this_month_first . " " . $today . " " . $pre_month_first . " " . $pre_month_last . " " . $last_month_first . " " . $last_month_last . "<br>";
                                                /* $sql_movement = "Select curr.mx, curr.mn, pre.mx, pre.mn, lasts.mx,lasts.mn from (SELECT MAX(high) as mx,MIN(low) as mn FROM `$name` WHERE date between '2017-11-01' and '2017-11-21') curr,(SELECT MAX(high) as mx,MIN(low) as mn FROM `$name` "
                                                  . "WHERE date between '2017-10-01' and '2017-10-31') pre,(SELECT MAX(high) as mx,MIN(low) as mn FROM `$name` WHERE date between '2017-09-01' and '2017-09-31') lasts"; */
                                                $sql_movement = "Select AVG(curr.mn) from (SELECT ((high-low)*100/low) as mn FROM `$table_name_fut` WHERE date between '$this_month_first' and '$this_month_last') curr";

                                                $result_movement = mysqli_query($con, $sql_movement);
                                                $n_movement = mysqli_num_rows($result_movement);
                                                if ($n_movement > 0) {
                                                    while ($row = mysqli_fetch_row($result_movement)) {                                     //inserting all fetch value to array  // echo "hello";
                                                        if ($row != null) {//echo serialize($row);
                                                            $this_q_mov = Round($row[0], 1);
                                                        } else {
                                                            $this_q_mov = 0;
                                                        }
                                                    }
                                                    $sql_movement = "Select AVG(pre.mn) from (SELECT ((high-low)*100/low) as mn FROM `$table_name_fut` "
                                                            . "WHERE date between '$pre_month_first' and '$pre_month_last') pre";
                                                    $result_movement = mysqli_query($con, $sql_movement);
                                                    while ($row = mysqli_fetch_row($result_movement)) {                                     //inserting all fetch value to array  // echo "hello";
                                                        if ($row != null) {//echo serialize($row);                                                       
                                                            $pre_q_mov = Round($row[0], 1);
                                                        } else {
                                                            $pre_q_mov = 0;
                                                        }
                                                    }
                                                    $sql_movement = "Select AVG(lasts.mn) from (SELECT ((high-low)*100/low) as mn FROM `$table_name_fut` WHERE date between '$last_month_first' and '$last_month_last') lasts";
                                                    $result_movement = mysqli_query($con, $sql_movement);
                                                    while ($row = mysqli_fetch_row($result_movement)) {                                     //inserting all fetch value to array  // echo "hello";
                                                        if ($row != null) {//echo serialize($row);
                                                            $last_mov = Round($row[0], 1);
                                                        } else {
                                                            $last_mov = 0;
                                                        }
                                                    }

                                                    $array_all_m[$total_data][16] = ABS($last_mov) . " - " . ABS($pre_q_mov) . " - " . ABS($this_q_mov);
                                                } else {
                                                    $array_all_m[$total_data][16] = "-";
                                                }







                                                $sql_all_avg = "SELECT AVG(ATM_vol) FROM `$table_name_nse` WHERE YEAR(date) = '2017' and days_of_expire > 4";

                                                $result_avg_pre = mysqli_query($con, $sql_all_avg);
                                                $n = mysqli_num_rows($result_avg_pre);
                                                /* if there is no search value in highlow_vol table then search in bliss_vol database */
                                                if ($n > 0) {
                                                    while ($row = mysqli_fetch_row($result_avg_pre)) {                                     //inserting all fetch value to array  // echo "hello";
                                                        if ($row != null) {//echo serialize($row);
                                                            if ($row[0] != 0) {
                                                                $array_all_m[$total_data][10] = Round($row[0], 1);
                                                            } else {
                                                                $array_all_m[$total_data][10] = "-";
                                                            }
                                                        }
                                                    }
                                                }

                                                $sql_all_avg = "SELECT AVG(ATM_vol) FROM `$table_name_nse` WHERE YEAR(date) = '2016' and days_of_expire > 4";

                                                $result_avg_last = mysqli_query($con, $sql_all_avg);
                                                $n = mysqli_num_rows($result_avg_last);
                                                /* if there is no search value in highlow_vol table then search in bliss_vol database */
                                                if ($n > 0) {
                                                    while ($row = mysqli_fetch_row($result_avg_last)) {                                     //inserting all fetch value to array  // echo "hello";
                                                        if ($row != null) {//echo serialize($row);
                                                            if ($row[0] != 0) {
                                                                $array_all_m[$total_data][15] = Round($row[0], 1);
                                                            } else {
                                                                $array_all_m[$total_data][15] = "-";
                                                            }
                                                            ;     //last vol 
                                                        }
                                                    }
                                                } else {
                                                    $array_all_m[$total_data][15] = "-";
                                                }
                                                $sql_result = "SELECT date FROM `earning2` WHERE name = '$name' and date < '$last_date1_nifty' order by date desc limit 1";
                                                $result_result = mysqli_query($con, $sql_result);
                                                $n_result = mysqli_num_rows($result_result);
                                                if ($n_result > 0) {
                                                    while ($row = mysqli_fetch_row($result_result)) {                                     //inserting all fetch value to array  // echo "hello";
                                                        if ($row != null) {//echo serialize($row);
                                                            $result_date = $row[0];     //last vol  

                                                            $days_ago = date('Y-m-d', strtotime('-3 days', strtotime($result_date)));
                                                            ;
                                                            $days_later = date('Y-m-d', strtotime('+3 days', strtotime($result_date)));
                                                            ;
                                                            $sql_result_vol = "SELECT AVG(ATM_vol),MAX(ATM_vol),MIN(NULLIF(ATM_vol, 0)) FROM `$table_name` WHERE date > '$days_ago' and date < '$days_later' ";

                                                            $result_result_vol = mysqli_query($con, $sql_result_vol);
                                                            $n_result_vol = mysqli_num_rows($result_result_vol);
                                                            /* if there is no search value in highlow_vol table then search in bliss_vol database */
                                                            if ($n_result_vol > 0) {
                                                                while ($row = mysqli_fetch_row($result_result_vol)) {                                     //inserting all fetch value to array
                                                                    if ($row != null) {

                                                                        $array_all_m[$total_data][12] = ROUND($row[2], 1) . " - " . ROUND($row[1], 1);  //high
                                                                        //   $array_all_m[$total_data][5] = ROUND($row[2],1)." / ".ROUND($row[1],1);  //high
                                                                        // $pre_q_mov = Round($row[3] - $row[4],1);
                                                                    }
                                                                }
                                                            }/* retrieve low data only when search is empty */
                                                        }
                                                    }
                                                } else {
                                                    $result_date = "";
                                                }
                                                $sql_result = "SELECT date FROM `earning2` WHERE name = '$name' order by date desc limit 1";
                                                $result_result = mysqli_query($con, $sql_result);
                                                $n_result = mysqli_num_rows($result_result);
                                                if ($n_result > 0) {
                                                    while ($row = mysqli_fetch_row($result_result)) {                                     //inserting all fetch value to array  // echo "hello";
                                                        if ($row != null) {//echo serialize($row);
                                                            $result_date = $row[0];     //last vol  
                                                        }
                                                    }
                                                } else {
                                                    $result_date = "";
                                                }
                                                $nse_last_date;
                                                $bliss_last_date;
                                                $sql = "SELECT ATM_vol,date FROM `$table_name_nse` where date = '$last_date1_nse_nifty'";                                     //FETCHING ALL company namre from db
// $sql = "SELECT a.date,a.time,a.spot,AVG(a.ATM_vol) FROM (select date,time,spot,ATM_vol from `vol_axisbank` Group by date DESC LIMIT 1,5) a";
                                                $result = mysqli_query($con, $sql);
                                                $n = mysqli_num_rows($result);
                                                /* if there is no search value in highlow_vol table then search in bliss_vol database */
                                                if ($n > 0) {
                                                    while ($row = mysqli_fetch_row($result)) {                                     //inserting all fetch value to array
                                                        if ($row != null) {/* insert high data in array */
                                                            $array_all_m[$total_data][13] = $row[0];
                                                            $nse_last_date = $row[1];
                                                            // $total_data = $total_data + 1;
                                                        }
                                                    }
                                                }/* retrieve low data only when search is empty */
                                                //  $sql_close = "SELECT ATM_vol,date from `$table_name` t1 JOIN (SELECT MAX(entry_number) as mx_et FROM `$table_name` GROUP BY date) t2 ON t1.entry_number = t2.mx_et WHERE ATM_vol > 0 group by date ORDER BY `t1`.`date` DESC limit 1,1";
                                                $sql_close = "SELECT ATM_vol,date from `$table_name` where date = '$nse_last_date' order by date,time DESC limit 1";

                                                $result_close = mysqli_query($con, $sql_close);
                                                while ($row_close = mysqli_fetch_row($result_close)) {                                     //inserting all fetch value to array
                                                    $array_all_m[$total_data][14] = $row_close[0];
                                                    $bliss_last_date = $row_close[1];
                                                }

                                                $sql_recommend = "SELECT iv from `recommend_iv` where script = '$name' ";

                                                $result_recommend = mysqli_query($con, $sql_recommend);
                                                $n = mysqli_num_rows($result_recommend);
                                                /* if there is no search value in highlow_vol table then search in bliss_vol database */
                                                if ($n > 0) {
                                                    while ($row_recommend = mysqli_fetch_row($result_recommend)) {                                     //inserting all fetch value to array
                                                        $recommed_iv = $row_recommend[0];
                                                    }
                                                } else {
                                                    $recommed_iv = 0;
                                                }

                                                if ($array_all_m[$total_data][10] == 0) {
                                                    $array_all_m[$total_data][10] = "-";
                                                }

                                                if (isset($array_all_m[$total_data][0])) {
                                                    $name_in = $array_all_m[$total_data][0];
                                                } Else {
                                                    $name_in = $name;
                                                }
                                                if (isset($array_all_m[$total_data][1])) {
                                                    $sector_in = $array_all_m[$total_data][1];
                                                } elsE {
                                                    $sector_in = $sector;
                                                }
                                                if (isset($array_all_m[$total_data][11])) {
                                                    $beta = $array_all_m[$total_data][11];
                                                } else {
                                                    $beta = "-";
                                                }
                                                if (isset($array_all_m[$total_data][9])) {
                                                    $daily_mov = $array_all_m[$total_data][9];
                                                } else {
                                                    $daily_mov = "-";
                                                }
                                                if (isset($array_all_m[$total_data][3])) {
                                                    $yes_in = $array_all_m[$total_data][3];
                                                } else {
                                                    $yes_in = "-";
                                                }
                                                if (isset($array_all_m[$total_data][4])) {
                                                    $q_avg_in = $array_all_m[$total_data][4];
                                                } else {
                                                    $q_avg_in = "--";
                                                }
                                                if (isset($array_all_m[$total_data][5])) {
                                                    $q_max_in = $array_all_m[$total_data][5];
                                                } else {
                                                    $q_max_in = "-";
                                                }
                                                if (isset($array_all_m[$total_data][6])) {
                                                    $pre_avg_in = $array_all_m[$total_data][6];
                                                } else {
                                                    $pre_avg_in = "-";
                                                }
                                                if (isset($array_all_m[$total_data][7])) {
                                                    $all_avg_in = $array_all_m[$total_data][7];
                                                } else {
                                                    $all_avg_in = "-";
                                                }
                                                if (isset($array_all_m[$total_data][8])) {
                                                    $pclose_in = $array_all_m[$total_data][8];
                                                } else {
                                                    $pclose_in = "-";
                                                }
                                                if (isset($array_all_m[$total_data][10])) {
                                                    $avg_vol_pre = $array_all_m[$total_data][10];
                                                } else {
                                                    $avg_vol_pre = "-";
                                                }
                                                if (isset($array_all_m[$total_data][12])) {
                                                    $result_vol = $array_all_m[$total_data][12];
                                                } else {
                                                    $result_vol = "-";
                                                }



                                                if (isset($array_all_m[$total_data][13])) {
                                                    $nse_close_vol = $array_all_m[$total_data][13];
                                                } else {
                                                    $nse_close_vol = "-";
                                                }
                                                if (isset($array_all_m[$total_data][14])) {
                                                    $bliss_close_vol = Round($array_all_m[$total_data][14], 1);
                                                } else {
                                                    $bliss_close_vol = "-";
                                                }
                                                if (isset($array_all_m[$total_data][15])) {
                                                    $avg_vol_last = $array_all_m[$total_data][15];
                                                } else {
                                                    $avg_vol_last = "-";
                                                }

                                                if ($nse_close_vol == 0 && $nse_last_date != $bliss_last_date) {
                                                    $bliss_close_vol = "-";
                                                }
                                                if (isset($array_all_m[$total_data][16])) {
                                                    $qtr_1_mov = $array_all_m[$total_data][16];
                                                } else {
                                                    $qtr_1_mov = "-";
                                                }
                                                if (isset($array_all_m[$total_data][17])) {
                                                    $qtr_1_vol = $array_all_m[$total_data][17];
                                                } else {
                                                    $qtr_1_vol = "-";
                                                }

                                                $total_data = $total_data + 1;


                                                //if(isset($array_all_m[$total_data][0]))
                                                // {
                                                if ($sector_in == "INDX") {
                                                    $result_date = $today;
                                                }


                                                $rs = mysqli_query($con, "INSERT INTO `iv` VALUES (DEFAULT,'$name_in','$beta','$yes_in','$q_avg_in','$qtr_1_vol','$q_max_in','$nse_close_vol','$sector_in','$result_date','$market_cap','$daily_mov','$qtr_1_mov','$result_vol','$pclose_in','$pre_avg_in','$all_avg_in','$avg_vol_pre','$avg_vol_last','$last_date1_nse_nifty','$last_date1_nifty','$bliss_close_vol','$recommed_iv','$nifty_f')");
                                                 $rs = mysqli_query($con_server, "INSERT INTO `iv` VALUES (DEFAULT,'$name_in','$beta','$yes_in','$q_avg_in','$qtr_1_vol','$q_max_in','$nse_close_vol','$sector_in','$result_date','$market_cap','$daily_mov','$qtr_1_mov','$result_vol','$pclose_in','$pre_avg_in','$all_avg_in','$avg_vol_pre','$avg_vol_last','$last_date1_nse_nifty','$last_date1_nifty','$bliss_close_vol','$recommed_iv','$nifty_f')");
                                                //$rs = mysqli_query($con_server, "INSERT INTO `iv` VALUES (DEFAULT,'$name_in','$sector_in','$beta','$daily_mov','$yes_in','$q_avg_in','$q_max_in','$result_vol','$pre_avg_in','$all_avg_in','$avg_vol_pre','$avg_vol_last','$pclose_in','$last_date1_nse_nifty','$result_date','$last_date1_nifty','$market_cap','$nse_close_vol','$bliss_close_vol','$qtr_1_mov','$qtr_1_vol','$recommed_iv','$nifty_f')");

                                                //}
                                            }
                                        }
                                    }
                                } else {
                                    echo "  <table id='vol-table' class=' table table-striped text-center table-bordered' >
                        <thead>
                            <tr>
                                <th class='col-lg-2'>Stock</th>
                                <th class='col-lg-2'>iv</th>
                                <th class='col-lg-2'>Sector</th>
                                <th class='col-lg-2'>date</th>
                                    <th class='col-lg-2'>NSE date</th>";
                                    $sql = "SELECT * FROM `companies` order by c_name ASC";
                                    $result_scrip = mysqli_query($con, $sql);
                                    $n_scrip = mysqli_num_rows($result_scrip);
                                    if ($n_scrip > 0) {
                                        while ($row_scrip = mysqli_fetch_row($result_scrip)) {                                     //inserting all fetch value to array  // echo "hello";
                                            if ($row_scrip != null) {//echo serialize($row);
                                                $name = ltrim(rtrim($row_scrip[0]));
                                                $d_name = $row_scrip[1];
                                                $sector = $row_scrip[3];
                                                $market_cap = $row_scrip[4];
                                                $search = rtrim(ltrim(strtolower($name)));
                                                $table_name = "vol_" . $search;

                                                $sql = "select date,time,spot,ATM_vol from `$table_name` where date = '$last_date1_nifty' order by entry_number DESC limit 1";                                     //FETCHING ALL company namre from db
                                                $result = mysqli_query($con, $sql);
                                                $n = mysqli_num_rows($result);
                                                /* if there is no search value in highlow_vol table then search in bliss_vol database */
                                                if ($n > 0) {
                                                    while ($row = mysqli_fetch_row($result)) {                                     //inserting all fetch value to array
                                                        if ($row != null) {

                                                            if ($row[3])
                                                                $yes_in = $row[3];  //ATM vol
                                                            else {
                                                                $yes_in = "";
                                                            }
                                                        }
                                                    }
                                                }/* retrieve low data only when search is empty */ else {
                                                    $yes_in = "";
                                                }
                                                $sql_result = "SELECT date FROM `earning2` WHERE name = '$name' order by date desc limit 1";
                                                $result_result = mysqli_query($con, $sql_result);
                                                $n_result = mysqli_num_rows($result_result);
                                                if ($n_result > 0) {
                                                    while ($row = mysqli_fetch_row($result_result)) {                                     //inserting all fetch value to array  // echo "hello";
                                                        if ($row != null) {//echo serialize($row);
                                                            $result_date = $row[0];     //last vol  
                                                        }
                                                    }
                                                } else {
                                                    $result_date = "";
                                                }
                                                if (!isset($array_all_m[$total_data][3])) {
                                                    $array_all_m[$total_data][3] = "";
                                                }
                                                echo "<tr><td> $name </td>  <td> $yes_in </td> <td> $sector </td> <td> $last_date1_nifty </td> <td> $last_date1_nse_nifty </td> </tr>";
                                                $rs = mysqli_query($con, "UPDATE `iv` set yesterday_iv = '$yes_in' , Time = '$last_date1_nifty', result_date = '$result_date'  where name = '$name' and Sector = '$sector' and DATE='$last_date1_nse_nifty'");
                                                $rs = mysqli_query($con_server, "UPDATE `iv` set yesterday_iv = '$yes_in' , Time = '$last_date1_nifty' , result_date = '$result_date'  where name = '$name' and Sector = '$sector' and DATE='$last_date1_nse_nifty'");
                                                $rs = mysqli_query($con, "UPDATE `iv2` set yesterday_iv = '$yes_in' , Time = '$last_date1_nifty' , result_date = '$result_date'  where name = '$name' and Sector = '$sector' and DATE='$last_date1_nse_nifty'");
                                                $rs = mysqli_query($con, "UPDATE `iv3` set yesterday_iv = '$yes_in' , Time = '$last_date1_nifty' , result_date = '$result_date'  where name = '$name' and Sector = '$sector' and DATE='$last_date1_nse_nifty'");
                                                $rs = mysqli_query($con_server, "UPDATE `iv2` set yesterday_iv = '$yes_in' , Time = '$last_date1_nifty' , result_date = '$result_date'  where name = '$name' and Sector = '$sector' and DATE='$last_date1_nse_nifty'");
                                                $rs = mysqli_query($con_server, "UPDATE `iv3` set yesterday_iv = '$yes_in' , Time = '$last_date1_nifty' , result_date = '$result_date'  where name = '$name' and Sector = '$sector' and DATE='$last_date1_nse_nifty'");
                                                $rs = mysqli_query($con, "UPDATE `iv_user` set yesterday_iv = '$yes_in' , Time = '$last_date1_nifty', result_date = '$result_date'  where name = '$name' and Sector = '$sector' and DATE='$last_date1_nse_nifty'");
                                                $rs = mysqli_query($con_server, "UPDATE `iv_user` set yesterday_iv = '$yes_in' , Time = '$last_date1_nifty' , result_date = '$result_date'  where name = '$name' and Sector = '$sector' and DATE='$last_date1_nse_nifty'");
                                                $rs = mysqli_query($con, "UPDATE `iv_close5` set yesterday_iv = '$yes_in' , Time = '$last_date1_nifty', result_date = '$result_date'  where name = '$name'  and DATE='$last_date1_nse_nifty'");
                                                $rs = mysqli_query($con_server, "UPDATE `iv_close5` set yesterday_iv = '$yes_in' , Time = '$last_date1_nifty' , result_date = '$result_date'  where name = '$name'  and DATE='$last_date1_nse_nifty'");


                                                if (!$rs) {
                                                    echo "failed";
                                                    echo $yes_in . " " . $last_date1_nifty . " " . $name . " " . $sector . " " . $last_date1_nse_nifty;
                                                }
                                            }
                                        }
                                    }
                                }

                                // echo json_encode(array("a" => $array_all_m));  //json code to encrypt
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

                                mysqli_close($con);
                                mysqli_close($con_server);
                                /*  mysqli_close($con);
                                  mysqli_close($con_future);
                                  mysqli_close($con_historical);
                                  mysqli_close($con); */
                                ?>
                            </tr>
                        </thead>
                    </table>
                </div>



            </div>
            <br><br>


        </div>

    </body>
</html>