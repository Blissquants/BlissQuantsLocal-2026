<!doctype html>
<?php
include("header.php");
include("./db_connect.php");
error_reporting(0);
?>
<html>
    <head>
        <title> BlissQuants - Delta Hedging | Fund Management </title>

        <script src="js/jquery-ui.js"></script>    
        <link rel="stylesheet" type="text/css" href="DataTables-1.10.9/media/css/jquery.dataTables.css">

        <script type="text/javascript" language="javascript" src="js/jquery.js"></script>
        <script type="text/javascript" language="javascript" src="DataTables-1.10.9/media/js/jquery.dataTables.js"></script>
        <script type="text/javascript" src="amstockchart/amcharts/amcharts.js"></script>
        <script type="text/javascript" src="amstockchart/amcharts/serial.js"></script>    
        <script type="text/javascript" src="amstockchart/amcharts/light.js"></script>    
        <link rel="stylesheet" type="text/css" href="bootstrap-3.3.4-dist/css/custom.css">    
        <script src="js/dateformat.js"></script>
        <script src="js/BlissIV_vol.js"></script>     


        <script src="https://www.amcharts.com/lib/3/plugins/export/export.min.js"></script>
        <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
        <script src="https://www.amcharts.com/lib/3/themes/light.js"></script>

        <style>
            span:hover{
                background-color: blue;
            }
            #chartdiv_vol {
                width		: 60%;
                position        :fixed;
                z-index         : 10; 
                height		: 60%;

                border          : 5px solid;
                border-color    : white;
                font-size	: 11px;
                background-color: rgb(58, 53, 49);  
                overflow-y:auto;
                display: none;
            }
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
            .table-striped>thead>tr:first-child>td, 
            .table-striped>thead>tr:first-child>th {
                background-color: rgb(132,194,37);
                font-size: 14px;
                color: blue;
                text-align: center;
                padding: 2px;
                white-space:nowrap;/*width according to table content*/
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
    <body  onload="range_sel('f4_iv_connect.php');">   <!-- by default load 1 day data -->  
        <div class="row wrap">    


            <div id="chartdiv_vol">
                <img alt="" height="200" width="200" src="loader.gif" />

            </div>
            <div id="get_name"></div>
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


            <div class="col-lg-10 col-md-10 col-sm-10 text-center "> 

                <span  class="small_font pull-right" id="last_update" style="color:white"></span>

                <ul class="nav nav-tabs">
                    <li > <a href="BlissIVHighLow.php" > High Vol </a></li>
                    <li > <a href="BlissIVlowhigh.php" > Low Vol </a></li>
                    <li > <a href="Intraday_IV.php" > Intraday ATM </a></li>   

                    <li > <a href="IV.php" > BlissVOL </a></li>
                    <li > <a href="BlissDelta_Data.php" > Delta Dashboard </a></li>
                    <li > <a href="IV_filter.php" > F1L </a></li>
                    <li > <a href="f2_iv.php" > F2H </a></li>
                    <li > <a href="F3R.php" > F3R </a></li>
                     <li > <a href="F3R_feb.php" > F3R Feb </a></li>
                    <li  class="active"> <a href="F4E.php" > F4LL </a></li>
                    <li  > <a href="NiftyBN_strikes.php" > NBN </a></li>
                    <li><form class="form-inline" role="form"> 
                            <div class="input-group">
                                <!-- USE TWITTER TYPEAHEAD JSON WITH API TO SEARCH -->
                                <input class="form-control control_color_1" id="search1" name="search" placeholder="Search for" onKeyUp ="range_sel('f4_iv_connect.php')" required>
                               <!-- <span class="input-group-btn ">
                                    <button  class="btn btn-default control_color_1"><i class="glyphicon glyphicon-search"></i></button>
                                </span>-->
                            </div>

                        </form> </li>
                    <li id="type"><form class="form-inline" role="form"> 
                            <span style="color:  rgb(132,194,37);"> Select chart type: </span>
                            <span class=" form-control control_color_1">
                                <input type="radio" name="type" value="line" onclick="setType(this.value);" checked="checked" /> Line
                            </span>
                            <span class="form-control control_color_1">
                                <input type="radio" name="type" value="column" onclick="setType(this.value);" /> Column
                            </span>
                        </form>
                    </li>

                </ul>
                <?php
                if (isset($_SESSION['admin']) || $_SESSION['email'] == 'vineetjain495@gmail.com' || $_SESSION['email'] == 'rupak.shah99@gmail.com') {
                    ?>
                    <div >

                        <table id="iv_vol-table" class="table table-striped text-center table-bordered" >
                            <thead>
                                <tr>
                                    <th class="col-lg-1">Stock</th>
                                    <th class="col-lg-1">Sector</th>
                                    <th class="col-lg-1">Prev <br>closed Price</th>

                                    <th class="col-lg-1">SEP/<br>OCT/NOV</th>

                                    <th class="col-lg-1">NSE <br>close vol</th>
                                    <th class="col-lg-1">BQ close</th>
                                    <th class="col-lg-1">Yesterday IV</th>
                                    <th class="col-lg-1">Oct-17 Quarter<br> Avg IV</th>
                                    <th class="col-lg-1">Oct-17 Quarter<br> Min/Max IV</th>
                                    <th class="col-lg-1">Result day<br> Min/Max IV </th>
                                    <th class="col-lg-1">July-17 Quarter<br> Avg IV</th>
                                    <th class="col-lg-1">Avg IV <br>since 2017</th>
                                    <th class="col-lg-1">Avg IV <br>since 2016</th>
                                    <th class="col-lg-1">Avg IV <br>since 2015</th>
                                    <th class="col-lg-1">Result Date</th>
                                    <th class="col-lg-1">Market Capital </th>
                                    <th class="col-lg-1">beta</th>


                                    <?php

                                    function remove_elm($arr, $key, $val, $within = FALSE) {
                                        foreach ($arr as $i => $array)
                                            if ($within && stripos($array[$key], $val) !== FALSE && (gettype($val) === gettype($array[$key])))
                                                unset($arr[$i]);
                                            elseif ($array[$key] === $val)
                                                unset($arr[$i]);

                                        return array_values($arr);
                                    }

                                    function variance_sample($a) {
                                        //variable and initializations
                                        $the_variance = 0.0;
                                        $the_mean = 0.0;
                                        $the_array_sum = array_sum($a); //sum the elements
                                        $number_elements = count($a); //count the number of elements
                                        //calculate the mean
                                        $the_mean = $the_array_sum / $number_elements;

                                        //calculate the variance
                                        for ($i = 0; $i < $number_elements; $i++) {
                                            //sum the array
                                            $the_variance = $the_variance + ($a[$i] - $the_mean) * ($a[$i] - $the_mean);
                                        }

                                        $the_variance = $the_variance / ($number_elements - 1.0);

                                        //return the variance
                                        return $the_variance;
                                    }

                                    function getCovariance($valuesA, $valuesB) {
                                        $countA = count($valuesA);
                                        $countB = count($valuesB);
                                        if ($countA != $countB) {
                                            trigger_error('Arrays with different sizes: countA=' . $countA . ', countB=' . $countB, E_USER_WARNING);
                                            return false;
                                        }

                                        if ($countA < 0) {
                                            trigger_error('Empty arrays', E_USER_WARNING);
                                            return false;
                                        }

                                        // Use library function if available
                                        if (function_exists('stats_covariance')) {
                                            return stats_covariance($valuesA, $valuesB);
                                        }

                                        $meanA = array_sum($valuesA) / floatval($countA);
                                        $meanB = array_sum($valuesB) / floatval($countB);
                                        $add = 0.0;

                                        for ($pos = 0; $pos < $countA; $pos++) {
                                            $valueA = $valuesA[$pos];
                                            if (!is_numeric($valueA)) {
                                                trigger_error('Not numerical value in array A at position ' . $pos . ', value=' . $valueA, E_USER_WARNING);
                                                return false;
                                            }

                                            $valueB = $valuesB[$pos];
                                            if (!is_numeric($valueB)) {
                                                trigger_error('Not numerical value in array B at position ' . $pos . ', value=' . $valueB, E_USER_WARNING);
                                                return false;
                                            }

                                            $difA = $valueA - $meanA;
                                            $difB = $valueB - $meanB;
                                            $add += ( $difA * $difB );
                                        } // for

                                        return $add / floatval($countA);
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
        } else {
            echo "<span class='col-lg-12 panel-heading'> Under Construction </span>";
        }
        ?>
    </body>
</html>