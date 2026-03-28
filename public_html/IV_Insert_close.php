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
                                /* function quarter_detail($date_for_detail) {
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



                                  $quarter = $firstmonth . "-" . $secondmonth . "-" . $thirdmonth;
                                  $quarter_detail = array("start_date" => $pre_start_date, "last_date" => $pre_end_date, "quarter" => $quarter, "year" => $year);
                                  return $quarter_detail;
                                  }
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
                                  } */

                                $today = date('Y-m-d');
                                // $today = "2018-04-13";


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

                                $result_nifty = mysqli_query($con, "SELECT date,time FROM `iv_close5` order by id DESC limit 1");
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
                                                $start_trade = 0;
                                                echo $row_scrip[5];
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
                                                            echo $row[3];
                                                            if ($row[3])
                                                                $yes_in = $row[3];  //ATM vol
                                                            else {
                                                                $yes_in = "";
                                                            }
                                                        }
                                                    }
                                                }/* retrieve low data only when search is empty */




                                                $result_start_trade = mysqli_query($con, "SELECT date,time,ATM_vol FROM `$table_name` WHERE date = '$last_date1_nifty' and time between '09:20:00' and '09:40:00' ORDER BY `entry_number` DESC limit 1" );
                                                $n_row_stxart_trade = mysqli_num_rows($result_start_trade);
                                                if ($n_row_start_trade > 0) {
                                                    while ($row = mysqli_fetch_row($result_start_trade)) {
                                                        if ($row != null) {
                                                            $start_trade = $row[2];
                                                        }
                                                    }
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

                                                $sql = "SELECT ATM_vol,date,days_of_expire,spot,ATM_price,ATM FROM `$table_name_nse` order by date DESC limit 5";                                     //FETCHING ALL company namre from db
                                                // $sql = "SELECT a.date,a.time,a.spot,AVG(a.ATM_vol) FROM (select date,time,spot,ATM_vol from `vol_axisbank` Group by date DESC LIMIT 1,5) a";
                                                $result = mysqli_query($con, $sql);
                                                $n = mysqli_num_rows($result);
                                                /* if there is no search value in highlow_vol table then search in bliss_vol database */
                                                $last_days_vol = array(0, 0, 0, 0, 0);
                                                $m = 0;
                                                if ($n > 0) {
                                                    while ($row = mysqli_fetch_row($result)) {                                     //inserting all fetch value to array
                                                        if ($row != null) {/* insert high data in array */
                                                            $last_days_vol[$m] = $row[0];
                                                            $last_dat_date[$m] = $row[1];
                                                            $days_of_expire[$m] = $row[2];
                                                            $last_spot[$m] = $row[3];
                                                            $last_price[$m] = $row[4];
                                                            $last_atm[$m] = $row[5];
                                                            $m++;
                                                            // $total_data = $total_data + 1;
                                                        }
                                                    }
                                                }
                                                //Convert it into a timestamp.
//Get the current timestamp.
                                                $now = strtotime($last_dat_date[0]);
                                                $ex_days = $days_of_expire[0];
                                                $then = strtotime($last_dat_date[0] . ' +1 day');
//Calculate the difference.
                                                $difference = $now - $then;
                                                //echo $difference;
//Convert seconds into days.
                                                $day_diff = floor($difference / (60 * 60 * 24));
                                                $spot = $last_spot[0];
                                                $atm = $last_atm[0];
                                                $atm_price = $last_price[0];
                                                echo $day_diff . " " . $spot . " " . $atm . " " . $atm_price . " ", $ex_days . " " . $now . " " . $then . " <br>";

                                                if ($ex_days + $day_diff > 0) {
                                                    $ex_days = $ex_days + $day_diff;
                                                    $get_vol = Round(option_implied_volatility(true, $spot, $atm, 0, $ex_days / 365, $atm_price) * 100, 1);
                                                    $bep = $get_vol;
                                                } else {
                                                    $bep = "-";
                                                }

                                                if (isset($array_all_m[$total_data][0])) {
                                                    $name_in = $array_all_m[$total_data][0];
                                                } Else {
                                                    $name_in = $name;
                                                }


                                                if (isset($array_all_m[$total_data][8])) {
                                                    $pclose_in = $array_all_m[$total_data][8];
                                                } else {
                                                    $pclose_in = "-";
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


                                                if ($nse_close_vol == 0 && $nse_last_date != $bliss_last_date) {
                                                    $bliss_close_vol = "-";
                                                }


                                                //$bep ="";
                                                $total_data = $total_data + 1;


                                                //if(isset($array_all_m[$total_data][0]))
                                                // {
                                                /*    if($sector_in == "INDX")
                                                  {
                                                  $result_date = $today;
                                                  } */


                                                $rs = mysqli_query($con, "INSERT INTO `iv_close5` VALUES (DEFAULT,'$name_in','$yes_in','$last_days_vol[0]','$last_days_vol[1]','$last_days_vol[2]','$last_days_vol[3]','$last_days_vol[4]','$bep','$last_date1_nse_nifty','$result_date','$last_date1_nifty','$bliss_close_vol','$nifty_f','$start_trade')");
                                                $rs = mysqli_query($con_server, "INSERT INTO `iv_close5` VALUES (DEFAULT,'$name_in','$yes_in','$last_days_vol[0]','$last_days_vol[1]','$last_days_vol[2]','$last_days_vol[3]','$last_days_vol[4]','$bep','$last_date1_nse_nifty','$result_date','$last_date1_nifty','$bliss_close_vol','$nifty_f')");
                                                unset($last_days_vol);
                                                unset($last_days_date);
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
                                                if (!isset($array_all_m[$total_data][2])) {
                                                    $array_all_m[$total_data][2] = "";
                                                }
                                               
                                            }
                                        }
                                    }
                                }

                                // echo json_encode(array("a" => $array_all_m));  //json code to encrypt

                                mysqli_close($con);
                                mysqli_close($con_server);
                                /*  mysqli_close($con);
                                  mysqli_close($con_future);
                                  mysqli_close($con_historical);
                                  mysqli_close($con); */

                                function option_implied_volatility($call, $S, $X, $r, $t, $o) {
// call = Boolean (to calc call, call=True, put: call=false)
// S = stock prics, X = strike price, r = no-risk interest rate
// t = time to maturity
// o = option price
// define some temp vars, to minimize function calls
                                    $sqt = sqrt($t);
                                    $MAX_ITER = 100;
                                    $ACC = 0.0001;

                                    $sigma = ($o / $S) / (0.398 * $sqt);
                                    for ($i = 0; $i < $MAX_ITER; $i++) {
                                        $price = black_scholes($call, $S, $X, $r, $sigma, $t);
                                        $diff = $o - $price;
                                        if (abs($diff) < $ACC)
                                            return $sigma;
                                        $d1 = (log($S / $X) + $r * $t) / ($sigma * $sqt) + 0.5 * $sigma * $sqt;
                                        $vega = $S * $sqt * ndist($d1);
                                        $sigma = $sigma + $diff / $vega;
                                    }
                                    return "Error, failed to converge";
                                }

                                function ndist($z) {
                                    return (1.0 / (sqrt(2 * PI()))) * exp(-0.5 * $z);
                                    //??  Math.exp(-0.5*z*z)
                                }

                                function black_scholes($call, $S, $X, $r, $v, $t) {
// call = Boolean (to calc call, call=True, put: call=false)
// S = stock prics, X = strike price, r = no-risk interest rate
// v = volitility (1 std dev of S for (1 yr? 1 month?, you pick)
// t = time to maturity
// define some temp vars, to minimize function calls
                                    $sqt = sqrt($t);
                                    $Nd2;  //N(d2), used often
                                    $nd1;  //n(d1), also used often
                                    $ert;  //e(-rt), ditto
                                    $delta;  //The delta of the option

                                    $d1 = (log($S / $X) + $r * $t) / ($v * $sqt) + 0.5 * ($v * $sqt);
                                    $d2 = $d1 - ($v * $sqt);

                                    if ($call) {
                                        $delta = N($d1);
                                        $Nd2 = N($d2);
                                    } else { //put
                                        $delta = -N(-$d1);
                                        $Nd2 = -N(-$d2);
                                    }

                                    $ert = exp(-$r * $t);
                                    $nd1 = ndist($d1);

                                    $gamma = $nd1 / ($S * $v * $sqt);
                                    $vega = $S * $sqt * $nd1;
                                    $theta = -($S * $v * $nd1) / (2 * $sqt) - $r * $X * $ert * $Nd2;
                                    $rho = $X * $t * $ert * $Nd2;

                                    return ( $S * $delta - $X * $ert * $Nd2);
                                }

                                function cumnormdist($x) {
                                    $b1 = 0.319381530;
                                    $b2 = -0.356563782;
                                    $b3 = 1.781477937;
                                    $b4 = -1.821255978;
                                    $b5 = 1.330274429;
                                    $p = 0.2316419;
                                    $c = 0.39894228;

                                    if ($x >= 0.0) {
                                        $t = 1.0 / ( 1.0 + $p * $x );
                                        return (1.0 - $c * exp(-$x * $x / 2.0) * $t *
                                                ( $t * ( $t * ( $t * ( $t * $b5 + $b4 ) + $b3 ) + $b2 ) + $b1 ));
                                    } else {
                                        $t = 1.0 / ( 1.0 - $p * $x );
                                        return ( $c * exp(-$x * $x / 2.0) * $t *
                                                ( $t * ( $t * ( $t * ( $t * $b5 + $b4 ) + $b3 ) + $b2 ) + $b1 ));
                                    }
                                }

                                function N($z) {
                                    $b1 = 0.31938153;
                                    $b2 = -0.356563782;
                                    $b3 = 1.781477937;
                                    $b4 = -1.821255978;
                                    $b5 = 1.330274429;
                                    $p = 0.2316419;
                                    $c2 = 0.3989423;
                                    $a = abs($z);
                                    if ($a > 6.0) {
                                        return 1.0;
                                    }
                                    $t = 1.0 / (1.0 + $a * $p);
                                    $b = $c2 * exp((-$z) * ($z / 2.0));
                                    $n = (((($b5 * $t + $b4) * $t + $b3) * $t + $b2) * $t + $b1) * $t;
                                    $n = 1.0 - $b * $n;
                                    if ($z < 0.0) {
                                        $n = 1.0 - $n;
                                    }
                                    return $n;
                                }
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