<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<?php
include './header.php';
/* if there is no search or first time page run then it will show nifty data */
if (isset($_GET['search1'])) {
    $a = $_GET['search1'];
    $search = $a;
//            if($search == 'nifty' || $search == 'NIFTY')
//            {
//                $search='^nsei';
//            }
} else {
    $search = "NIFTY";
}

$con = mysqli_connect("localhost", "root", "");
/* get market price from bliss defined function get_cmp */
//$cmp = get_cmp($search);
$cmp = "";
/* bliss defined function get_cmp to get market price from google api */

function get_cmp($eq_name) {

    //$file = "http://www.google.com/finance/info?q=NSE:$eq_name";
    $file = "http://www.alphavantage.co/query?function=GLOBAL_QUOTE&symbol=NSE:$eq_name&apikey=TVNR";
    //  echo $file;
    //Obtain Quote Info
    $quote = file_get_contents($file);
    //  echo serialize($quote);

    /* get value from string */
    $link1 = explode(":", $quote);
    $link2 = explode('"', $link1[4]);
    // echo serialize($link2[1]);
    //  $link1 = explode("{", $link1[2]);
    /* $json = str_replace("\n", "", $quote);
      //  echo $json;
      //Remove //, [ and ] to build qualified string
      $data = substr($json, 4, strlen($json) - 5);

      //decode JSON data
      $json_output = json_decode(utf8_decode($data));

      $cmp = floatval(str_replace(',', '', $json_output->l));
      return $cmp; */
    return floatval($link2[1]);
}

// echo $date2;
?> 
<html>
    <head>
        <title>Bliss Delta Data</title>   
        <script src="js/jquery-ui.js"></script>    
        <link rel="stylesheet" href="css/jquery-ui.css">
        <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">
        <script type="text/javascript" language="javascript" src="bootstrap-3.3.4-dist/js/jquery.carouFredSel-6.0.4-packed.js"></script>
        <link rel="stylesheet" href="//code.jquery.com/ui/1.12.0/themes/base/jquery-ui.css">      
        <script type="text/javascript" language="javascript" src="js/jquery.js"></script>
        <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>
        <script type="text/javascript" src="amstockchart/amcharts/amcharts.js"></script>
        <script type="text/javascript" src="amstockchart/amcharts/serial.js"></script>    

        <script type="text/javascript" src="amstockchart/amcharts/themes/light.js"></script>
        <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">  
        <script src="js/BlissDelta_Data.js"></script>
        <script src="js/dateformat.js"></script>
        <script src="implied-volatility-master/implied-volatility.js"></script>
        <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/BlissData.css">    

        <style>
            .ui-autocomplete {
                max-height: 100px;
                overflow-y: auto;
                background-color: #474545;

                overflow-x: hidden;
            }
            * html .ui-autocomplete {
                height: 100px;
            }
            .ui-menu-item > a.ui-corner-all {

                color: rgb(132,194,37) !important;
            }

            #chartdiv_vol_delta {
                width		: 500px;
                position        :absolute;
                z-index         : 10; 
                height		: 200px;;
                left            : 50%;
                top             : 25%;
                box-shadow: 10px 10px 20px  #000000;

            }
            @media (min-width: 1600px) and (max-width: 3500px) { 
                #chartdiv_vol_delta {
                    width		: 500px;
                    position        :absolute;
                    z-index         : 10; 
                    height		: 200px;;
                    left            : 50%;
                    top             : 20%;
                    box-shadow: 10px 10px 20px  #000000;

                }   

            }

            @media (min-width: 800px) and (max-width: 1100px) { 
                #chartdiv_vol_delta {
                    width		: 450px;
                    position        :absolute;
                    z-index         : 10; 
                    height		: 200px;;
                    left            : 50%;
                    top             : 35%;
                    box-shadow: 10px 10px 20px  #000000;

                }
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
                #chartdiv_vol_delta {
                    width		: 300px;
                    position        :absolute;
                    z-index         : 10; 
                    height		: 200px;;
                    left            : 50%;
                    top             : 45%;
                    box-shadow: 10px 10px 20px  #000000;

                }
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
                .nav-pills{    
                    margin-left: 0%;   
                }
                .nav-pills1{    
                    margin-left: 0%;  
                    padding-top:70%;
                }

            }

        </style>       

    </head>
    <body>  
        <div class="row wrap">
            <div id="chartdiv_vol_delta"> </div>  

            <div class="col-lg-2 col-md-2 col-sm-2">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle  btn-lg" data-toggle="collapse" data-target=".bliss-data-menu">
                        <span class="title_all">Data-Menu</span><span class="glyphicon glyphicon-th"></span>
                    </button>
                </div> 
                <div class="bliss-data-menu">

                    <ul class="nav nav-stacked nav-pills">                  
                        <li><a  href="Intraday_IV.php" class="active" >Implied Volatality</a></li> 
                        <li><a href="get_collar.php">Live Strategy</a></li>
                        <li><a  href="Bliss_Daily_Data_Display.php">Daily M2M</a></li>
                        <li><a href="Imbalance_vol_spread.php" >Extra</a></li>
                    </ul>  

                </div>
            </div>

            <div class="col-lg-9 col-md-9 col-sm-9 text-center">   


                <span  class="small_font pull-right" id="earning_update"></span>

                <ul class="nav nav-tabs">


                    <li > <a href="BlissIVHighLow.php" > High Vol </a></li>
                    <li > <a href="BlissIVlowhigh.php" > Low Vol </a></li>
                    <li > <a href="Intraday_IV.php" > Intraday ATM </a></li>

                    <li  > <a href="IV.php" > BlissVOL </a></li>

                    <li class="active"> <a href="BlissDelta_Data.php" > Delta Dashboard </a></li>
                    <li > <a href="IV_filter.php" > F1L </a></li>
                    <li  > <a href="f2_iv.php" > F2H </a></li>
                    <li > <a href="F3R.php" > F3R </a></li>
                    <li  > <a href="F4E.php" > F4E </a></li>
                    <li  > <a href="NiftyBN_strikes.php" > NBN </a></li>
                </ul>
                <div class="row" >
                    <div class="Col-lg-12 col-md-12 col-sm-12">
                        <div class="col-lg-4 col-md-4 col-sm-4">
                            <br><br><br><br>
                            <form class="form-inline text-center" role="form">  

                                <!-- SEARCH Bar -->
                                <label id="company_name" style="text-align: left"><?php echo $search; ?> @  <?php echo $cmp; ?></label>
                                <!-- Retrive Search Name -->
                                <input id="search1" name="search1"  class="form-control control_color_1"  placeholder="Search for quotes" VALUE="<?php echo $search; ?>">


                            </form><br><br>
                            <!-- Get Spread -->
                            <label id="Spread">Spread Data</label><br>
                            <table  class=" table table-striped  text-center" >
                                <thead>
                                    <tr>
                                        <th>ATM</th>
                                        <th>OTM</th>
                                        <th>Diffrence</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    /* select database */
                                    if (mysqli_connect_errno()) {
                                        echo "Failed to connect to MySQL: " . mysqli_connect_error();
                                    } else {
                                        $sel_db = mysqli_select_db($con, "bliss");
                                    }
                                    //get spread data
                                    // get last date
                                    $sql6 = "SELECT date FROM `iv_spread` order by id DESC limit 1";                  //select db

                                    $result6 = mysqli_query($con, $sql6);
                                    $n6 = mysqli_num_rows($result6);
                                    if ($n6 > 0) {
                                        while ($row = mysqli_fetch_row($result6)) {
                                            if ($row != null) {
                                                $last_date1 = $row[0];                //take last date of updation assuming that vol_acc table is updating properly
                                            }
                                        }
                                    }
//get last vol spread in scrip 
                                    $sql3 = "SELECT id, script, strike, vol, spread, options FROM  `iv_spread` 
                                    INNER JOIN (SELECT MAX( id ) AS maxID, options AS op FROM  `iv_spread` 
                                    WHERE script =  '$search' AND DATE =  '$last_date1' GROUP BY op)maxID ON maxID.maxID = id";

                                    $result3 = mysqli_query($con, $sql3);
                                    $n3 = mysqli_num_rows($result3);


                                    if ($n3 > 0) {
                                        //echo "hello iiiiiiiiiiiiii";
                                        while ($row = mysqli_fetch_row($result3)) {
                                            if ($row != null && $row[4] > 2) {

                                                $strike1 = explode(" - ", $row[2]);
                                                $option1 = explode(" - ", $row[5]);
                                                //   echo $row[0],$row[1],$row[2];
                                                ?>
                                                <tr>

                                                    <td><?php echo $strike1[0] . " " . $option1[0]; ?></td>
                                                    <td><?php echo $strike1[1] . " " . $option1[1]; ?></td>
                                                    <td><?php echo $row[4]; ?></td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="3"><?php echo 'No Spread More Than 2%'; ?></td>

                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                            <br><br>

                        </div>
                        <div   class="col-lg-8 col-md-8 col-sm-8">


                        </div>


                    </div>
                </div>
                <hr>
                <!-- Display OHLC Vol Data -->
                <div  class="col-lg-12 col-md-12 col-sm-12">

                    <lable id="spread">VOL Projection</lable><br><br>
                    <table class=" table table-striped text-center" >
                        <thead>
                            <tr>
                                <th>Opening Vol</th>
                                <th>Current Vol</th>
                                <th>High Vol</th>
                                <th>Low Vol</th>
                                <th>Previous Close Vol</th>
                                <th>Next Day Opening Vol</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td><label id="openvol" name="openvol"></label></td>


                                <?php
                                /* select bliss vol database to get vol data */
                                $sel_db = mysqli_select_db($con, "bliss_vol");
                                mysqli_set_charset($con, 'utf8'); //select db
//$date1 = "2016-07-21";
                                $date1 = date('Y-m-d');
                                /* $dates1 = explode("/", $date1);
                                  $date1 = $dates1[0]; //take one date
                                  if (count($dates1) > 1) { // check whether second date is there or not
                                  $date2 = $dates1[1]; // insert second date
                                  } else { */
                                $date2 = $date1;
//}

                                $array2 = (array) null;
//$today = $date1;
                                /* get full code or name of search scrip */
                                /* if ($search == "") {
                                  $sql = "SELECT * FROM `companies` order by c_name $sort";                                     //FETCHING ALL company namre from db
                                  } else { */
                                $sql = "SELECT * FROM `companies` WHERE c_name LIKE '$search%'";
//}
                                $result = mysqli_query($con, $sql);
                                $n = mysqli_num_rows($result);
                                if ($n > 0) {
                                    while ($row = mysqli_fetch_row($result)) {                                     //inserting all fetch value to array
                                        if ($row != null) {
                                            $array2[] = $row[1];
                                        }
                                    }
                                    for ($i = 0; $i < $n; $i++) {                                               //calculate last inserted value is maximum of particular or not
                                        $table_name = strtolower("vol_" . $array2[$i]);

                                        /* $sql3 = "SELECT ROUND(ATM_vol,1),date,time FROM `$table_name` WHERE ATM_vol  > 10 and ATM_vol <> '50.0' and date between '$date1' and '$date2' order by entry_number";
                                          $result3 = mysqli_query($con, $sql3);
                                          $n3 = mysqli_num_rows($result3);
                                          if ($n3 > 0) {
                                          while ($row = mysqli_fetch_row($result3)) {
                                          if ($row != null) {

                                          $time = date("g:i a", strtotime($row[2]));


                                          if ($date1 == $date2) {

                                          } else {
                                          $date = new DateTime($row[1]);
                                          $date = $date->format('d M Y');
                                          }

                                          // echo $table_name;
                                          }
                                          } */
                                        /* get current , max and min vol */
                                        $sql_vol_highlow = "SELECT  ROUND( ATM_vol, 1 ) as current,ROUND( maxv.maxvol, 1),ROUND( maxv.minvol, 1)
                                                FROM `$table_name`,(SELECT  MAX(ATM_vol) as maxvol,MIN(ATM_vol) as minvol FROM `$table_name` where date
                                                BETWEEN '$date1'
                                                AND '$date2'
                                                )maxv
                                                ORDER BY entry_number DESC
                                                LIMIT 1";
                                        /* Get last second second value for previous day vol */
                                        $sql2 = "select ROUND( ATM_vol, 1) from `$table_name` ORDER BY entry_number DESC LIMIT 1 , 1";
                                        $result2 = mysqli_query($con, $sql2);
                                        $n2 = mysqli_num_rows($result2);
                                        //and ATM_vol <> '50.0'
                                        $result_vol_highlow = mysqli_query($con, $sql_vol_highlow);
                                        $n3 = mysqli_num_rows($result_vol_highlow);

                                        if ($n3 > 0) {
                                            while ($row = mysqli_fetch_row($result_vol_highlow)) {
                                                if ($row != null) {
                                                    $current = $row[0];
                                                    ?>
                                                    <td><?php
                                                        if (isset($current)) {
                                                            echo $current;
                                                        } else {
                                                            echo '-';
                                                        }
                                                        ?></td>


                                                    <td><?php echo $row[1]; ?></td>
                                                    <td><?php echo $row[2]; ?></td>
                                                    <?php
                                                } else {
                                                    ?>
                                                    <td><?php echo '-'; ?></td>
                                                    <td><?php echo '-'; ?></td>
                                                    <?php
                                                }
                                            }
                                        }
                                        // }
                                    }
                                }
                                /*                                 * select bliss database for companies result(earning2) economic data */
                                $sel_db = mysqli_select_db($con, "bliss");
                                ?>
                                <?php
                                if (isset($result2)) {
                                    while ($row = mysqli_fetch_row($result2)) {
                                        ?>
                                        <td> <?php echo $row[0]; ?></td>


                                        <?php
                                    }
                                } else {
                                    ?>
                                    <td> <?php echo '-'; ?></td>
                                    <?php
                                }
                                date_default_timezone_set("ASIA/KOLKATA");
                                $current_time = date("h:i");
                                $current_day = date("l");
                                if ($current_time > "3.30" || $current_day != 'Saturday' || $current_day != 'Sunday') {
                                    ?>
                                    <td><label id="nextvol" name="nextvol"></label></td>
                                    <?php
                                } else {
                                    ?>
                                    <td><label><?php echo '-'; ?></label></td> 
                                    <?php
                                }
                                ?>
                            </tr>
                        </tbody>
                    </table>
                    <lable id="spread">Weekly Vol</lable><br><br>
                    <table class="table table-striped text-center" >
                        <thead>

                            <?php
                            $sql2 = "SELECT week_number,high,low,d_name,last_date FROM `week_highlow` where id in (SELECT max(id) FROM `week_highlow` where name = '$search' GROUP BY week_number ) order by id asc";
                            $result2 = mysqli_query($con, $sql2);
                            $n2 = mysqli_num_rows($result2);
                            //  $row = mysqli_fetch_row($result2);

                            $month = date('F', strtotime($row[4]));
                            /*     $month = explode(" ", $month);
                              $month = array_splice($month, 0, 3); */
                            $week_count = 0;
                            while ($row = mysqli_fetch_row($result2)) {
                                $month = date('F', strtotime($row[4]));
                                if ($row[0] == "week1")
                                    $array_week_vol[$week_count]['week_number'] = "First Week ( " . $month . " )";
                                elseif ($row[0] == "week2")
                                    $array_week_vol[$week_count]['week_number'] = "Second Week ( " . $month . " )";
                                elseif ($row[0] == "week3")
                                    $array_week_vol[$week_count]['week_number'] = "Third Week ( " . $month . " )";
                                $array_week_vol[$week_count]['high'] = $row[1];
                                $array_week_vol[$week_count]['low'] = $row[2];
                                //  echo serialize($row);
                                $week_count++;
                            }
                            echo "   <tr>
                         <th colspan='2'><label>" . $array_week_vol[0]['week_number'] . "</label></th>
                            <th colspan='2'><label>" . $array_week_vol[1]['week_number'] . "</label></th>
                            <th colspan='2'><label>" . $array_week_vol[2]['week_number'] . "</label></th>
                     <!--   <th colspan='2'>Graph</th> -->
                        </tr>
                         </thead>
                         <thead>
                        <tr>
                            <th >High</th>
                            <th >Low</th>
                            <th >High</th>
                            <th >Low</th>
                            <th >High</th>
                            <th >Low</th>
                           
                        </tr>
                    </thead>

                    <tbody>
                        <tr>"
                            . " <td> <label>" . $array_week_vol[0]['high'] . "</label></td>
                            <td> <label>" . $array_week_vol[0]['low'] . "</label></td>"
                            . " <td> <label>" . $array_week_vol[1]['high'] . "</label></td>
                            <td> <label>" . $array_week_vol[1]['low'] . "</label></td>"
                            . " <td> <label>" . $array_week_vol[2]['high'] . "</label></td>
                            <td> <label>" . $array_week_vol[2]['low'] . "</label></td></tbody></table>";
                            //   =$row[1];
                            $array_week_vol[$week_count]['low'] = $row[2];

                            while ($row = mysqli_fetch_row($result2)) {
                                $array_week_vol[$week_count] = $row;
                                //  echo serialize($row);
                                ?>
                            <td> <label><?php // echo $row[1]; ?></label></td>
                            <td> <label><?php //echo $row[2];  ?></label></td>

                            <?php
                            $week_count++;
                        }
                        // echo  serialize($array_week_vol);
                        ?>
<!--<td> <label><img src='image/<?php ?>.jpg' alt='img' height='15' width='20'/> </label></td>-->
                        </tr>
                        </tbody>
                    </table>
                    <!--                   <label>Opening Vol:-</label><label id="openvol" name="openvol"></label><br>
                                       <label>Current Vol:-<?php //echo $current;   ?></label><br>
<?php
//                    if($n2>0)
//                    {
//                      while($row = mysqli_fetch_row($result2))
//                      {
//                          if($row != null)
//                          {    
?>
                                       <label>previous Close Vol    :-    <?php //echo $row[0];  ?></label><br>
                    <?php
//                          }
//                      }
//                    }
                    ?>
                                       <label>Next Day Opening Vol:-</label><br>-->
                </div>
                <hr>

                <div  class="col-lg-12 col-md-12 col-sm-12"> 
                    <table class=" text-center" width="100%">
                        <tr>
                            <td>

                                <input type='button' class="form-control control_color_1" id='b1' onclick="prevdate()" value="<<" >                        

                            </td>
                            <td colspan="2">
                        <lable id="spread">Last Five Day Movement</lable><br><br>
                        </td>
                        <td>

                            <input type='button' class="form-control control_color_1" id='b2' onclick="nextdate()" value=">>" >                        

                        </td>
                        </tr>
                    </table>



                    <table id="delta-table"   class=" table table-striped table-bordered text-center" width="100%">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>High-Low</th>
                                <th>Difference</th>

                            </tr>
                        </thead>
                    </table>
                </div>
                <hr>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="col-lg-6 col-md-6 col-sm-6">
<?php
//get current date
$curr_date = date('Y-m-d');
/* check if search value is nifty then show economic data and for scrip show result date */
if ($search == 'nifty' || $search == 'NIFTY') {
    ?>
                                <label>Previous Event</label>
                                <table  class=" table table-striped text-center" >
                                    <thead>
                                        <tr>
                                            <th>Event Name</th>
                                            <th>Date</th>

                                        </tr>
                                    </thead>
                                    <tbody>
    <?php
    // show past event
    $sql = "SELECT event,date FROM `event_scrip` WHERE  date < '$curr_date' and scrip = '$search' ORDER BY date desc limit 1";
    $result = mysqli_query($con, $sql); //excute query        
    $n = mysqli_num_rows($result); // give number of rows  
    if ($n > 0) {
        while ($row1 = mysqli_fetch_row($result)) { //fetch row one by one in loop
            ?>
                                                <tr>
                                                    <td><?php echo $row1[0]; ?></td>
                                                    <td><?php echo $row1[1]; ?></td>
                                                </tr>
            <?php
        }
    } else {
        ?>
                                            <tr>
                                                <td colspan="2"><?php echo 'Date not declared yet'; ?></td>
                                            </tr>
        <?php
    }
    ?>                           
                                        <?php
                                        // show past event
                                        $sql = "SELECT event,date FROM `economic_data`WHERE  date < '$curr_date' ORDER BY date desc limit 1";
                                        $result = mysqli_query($con, $sql); //excute query        
                                        $n = mysqli_num_rows($result); // give number of rows  
                                        if ($n > 0) {
                                            while ($row1 = mysqli_fetch_row($result)) { //fetch row one by one in loop
                                                ?>
                                                <tr>
                                                    <td><?php echo $row1[0]; ?></td>
                                                    <td><?php echo $row1[1]; ?></td>
                                                </tr>
            <?php
        }
    } else {
        ?>
                                            <tr>
                                                <td colspan="2"><?php echo 'Date not declared yet'; ?></td>
                                            </tr>
        <?php
    }
    ?>
                                    </tbody>
                                </table>
    <?php
} else {
    ?>
                                <label>Previous Result</label>
                                <table  class=" table table-striped text-center" >
                                    <thead>
                                        <tr>
                                            <th>Time</th>
                                            <th>Movement</th>

                                        </tr>
                                    </thead>
                                    <tbody>
    <?php
//   //show past result
    $sql = "SELECT date,ROUND(movement,1) FROM `earning2` WHERE  name = '$search' and date < '$curr_date' ORDER BY date desc limit 1";
    $result = mysqli_query($con, $sql); //excute query        
    $n = mysqli_num_rows($result); // give number of rows        
    if ($n > 0) {
        while ($row1 = mysqli_fetch_row($result)) { //fetch row one by one in loop
            ?>                    
                                                <tr>
                                                    <td><?php echo $row1[0]; ?></td>
                                                    <td><?php echo $row1[1] . " %"; ?></td>
                                                </tr>
            <?php
        }
    } else {
        ?>
                                            <tr>
                                                <td colspan="2"><?php echo 'No record found' ?></td>
                                            </tr>
        <?php
    }
    ?>
                                    </tbody>

                                </table>
    <?php
}
?>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">

<?php
if ($search == 'nifty' || $search == 'NIFTY') {
    ?>
                                <label>Upcoming Event</label>
                                <table  class=" table table-striped text-center" >
                                    <thead>
                                        <tr>
                                            <th>Event Name</th>
                                            <th>Date</th>

                                        </tr>
                                    </thead>
                                    <tbody>
    <?php
    // show upcoming event
    $sql = "SELECT event,date FROM `economic_data`WHERE  date >= '$curr_date' ORDER BY date asc limit 1";
    $result = mysqli_query($con, $sql); //excute query        
    $n = mysqli_num_rows($result); // give number of rows  
    if ($n > 0) {
        while ($row1 = mysqli_fetch_row($result)) { //fetch row one by one in loop
            ?>
                                                <tr>
                                                    <td><?php echo $row1[0]; ?></td>
                                                    <td><?php echo $row1[1]; ?></td>
                                                </tr>
            <?php
        }
    } else {
        ?>
                                            <tr>
                                                <td colspan="2"><?php echo 'Date not declared yet'; ?></td>
                                            </tr>
        <?php
    }
    ?>
                                    </tbody>
                                </table>
    <?php
} else {
    ?>
                                <label>Upcoming Result</label>
                                <table  class=" table table-striped text-center" >
                                    <thead>
                                        <tr>
                                            <th>Time</th>
                                            <th>Movement</th>

                                        </tr>
                                    </thead>
                                    <tbody>
    <?php
    //upcoming result
    $sql = "SELECT date,ROUND(movement,1) FROM `earning2` WHERE  name = '$search' and date > '$curr_date' ORDER BY date desc limit 1";
    $result = mysqli_query($con, $sql); //excute query        
    $n = mysqli_num_rows($result); // give number of rows  
    if ($n > 0) {
        while ($row1 = mysqli_fetch_row($result)) { //fetch row one by one in loop
            ?>
                                                <tr>
                                                    <td><?php echo $row1[0]; ?></td>
                                                    <td><?php echo $row1[1] . " %"; ?></td>
                                                </tr>
            <?php
        }
    } else {
        ?>
                                            <tr>
                                                <td colspan="2"><?php echo 'Date not declared yet'; ?></td>
                                            </tr>
        <?php
    }
    ?>
                                    </tbody>
                                </table>
    <?php
}
?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
include ("./html/footer.html");
?>
    </body>
</html>



